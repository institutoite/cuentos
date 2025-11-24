<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;

class StoryGeneratorService
{
    public function generate(User $user, array $options): array
    {
        $genre = $options['genre'];
        $tone = $options['tone'];
        $length = $options['length'];

        $profile = [
            'nombre' => $user->nombre_nino ?? $user->name ?? 'El protagonista',
            'colegio' => $user->colegio,
            'grado' => $user->grado,
            'mascotas' => $this->parseMascotas($user->mascotas),
            'ciudad' => $user->ciudad,
            'pais' => $user->pais,
            'color_favorito' => $user->color_favorito,
            'comida_favorita' => $user->comida_favorita,
            'deporte_favorito' => $user->deporte_favorito,
            'hobby_principal' => $user->hobby_principal,
            'materia_favorita' => $user->materia_favorita,
            'sueno_profesion' => $user->sueno_profesion,
            'idioma_nativo' => $user->idioma_nativo,
            'idiomas' => $this->parseIdiomas($user->idiomas),
            'personaje_favorito' => $user->personaje_favorito,
            'libro_favorito' => $user->libro_favorito,
            'animal_favorito' => $user->animal_favorito,
            'pronombre' => $user->pronombre,
        ];

        $prompt = $this->buildPrompt($profile, $genre, $tone, $length);
        $storyText = $this->callOpenAI($prompt);
        $questions = $this->generateQuestions($storyText, $length);

        return [
            'content' => $storyText,
            'questions' => $questions,
            'metadata' => [
                'profile_used' => $profile,
                'genre' => $genre,
                'tone' => $tone,
                'length' => $length,
                'prompt' => $prompt
            ]
        ];
    }

    protected function buildPrompt(array $profile, string $genre, string $tone, string $length): string
    {
        $nombre = $profile['nombre'];
        $mascotas = $profile['mascotas'];
        $mascotasTexto = empty($mascotas) ? '' : 'Incluye a las mascotas: '.implode(', ', $mascotas).'.';
        $colegio = $profile['colegio'] ? 'El colegio se llama '.$profile['colegio'].'.' : '';
        $grado = $profile['grado'] ? 'Está en el grado/curso '.$profile['grado'].'.' : '';
        $ciudad = $profile['ciudad'] ? 'La ciudad es '.$profile['ciudad'].'.' : '';
        $pais = $profile['pais'] ? 'El país es '.$profile['pais'].'.' : '';
        $color = $profile['color_favorito'] ? 'Color favorito: '.$profile['color_favorito'].'.' : '';
        $comida = $profile['comida_favorita'] ? 'Comida favorita: '.$profile['comida_favorita'].'.' : '';
        $deporte = $profile['deporte_favorito'] ? 'Deporte favorito: '.$profile['deporte_favorito'].'.' : '';
        $hobby = $profile['hobby_principal'] ? 'Hobby principal: '.$profile['hobby_principal'].'.' : '';
        $materia = $profile['materia_favorita'] ? 'Materia favorita: '.$profile['materia_favorita'].'.' : '';
        $sueno = $profile['sueno_profesion'] ? 'Sueño de profesión: '.$profile['sueno_profesion'].'.' : '';
        $idioma = $profile['idioma_nativo'] ? 'Idioma nativo: '.$profile['idioma_nativo'].'.' : '';
        $idiomas = !empty($profile['idiomas']) ? 'Otros idiomas: '.implode(', ', $profile['idiomas']).'.' : '';
        $personaje = $profile['personaje_favorito'] ? 'Personaje favorito: '.$profile['personaje_favorito'].'.' : '';
        $libro = $profile['libro_favorito'] ? 'Libro favorito: '.$profile['libro_favorito'].'.' : '';
        $animal = $profile['animal_favorito'] ? 'Animal favorito: '.$profile['animal_favorito'].'.' : '';
        $pronombre = $profile['pronombre'] ? 'Usa pronombre: '.$profile['pronombre'].'.' : '';

        $safety = 'Nunca menciones teléfono ni datos sensibles. Lenguaje claro y apto para menores.';
        $terrorExtra = $genre === 'terror' ? 'Debe ser miedo suave, misterioso, sin violencia explícita.' : '';

        $lengthInstruccion = match($length) {
            'corto' => 'Escribe un cuento de hasta ~3 párrafos.',
            'medio' => 'Escribe un cuento de 5-6 párrafos.',
            'largo' => 'Escribe un cuento de 8-10 párrafos.',
            'larguisimo' => 'Escribe un cuento extenso de 12-16 párrafos.',
            default => 'Escribe un cuento de longitud moderada.'
        };

        return "Genera un cuento de género $genre con tono $tone. Protagonista: $nombre. $pronombre $mascotasTexto $colegio $grado $ciudad $pais $color $comida $deporte $hobby $materia $sueno $idioma $idiomas $personaje $libro $animal $lengthInstruccion $terrorExtra $safety";
    }

    protected function callOpenAI(string $prompt): string
    {
        $apiKey = env('OPENAI_API_KEY');
        if (!$apiKey) {
            return 'ERROR: Falta OPENAI_API_KEY en .env.';
        }

        $model = config('openai.model', 'gpt-4o-mini');
        $temperature = config('openai.temperature', 0.8);

        try {
            $response = Http::withToken($apiKey)->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => 'Eres un asistente que escribe cuentos infantiles personalizados.'],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => $temperature,
            ]);
            if ($response->failed()) {
                return 'ERROR API: '.$response->status().' '.$response->body();
            }
            $data = $response->json();
            return $data['choices'][0]['message']['content'] ?? 'ERROR: Respuesta vacía.';
        } catch (\Throwable $e) {
            return 'ERROR excepción: '.$e->getMessage();
        }
    }

    protected function parseMascotas(?string $mascotas): array
    {
        if (!$mascotas) return [];
        return array_values(array_filter(array_map('trim', explode(',', $mascotas))));
    }

    protected function parseIdiomas(?string $idiomas): array
    {
        if (!$idiomas) return [];
        return array_values(array_filter(array_map('trim', explode(',', $idiomas))));
    }

    protected function generateQuestions(string $story, string $length): array
    {
        $count = match($length) {
            'corto' => 3,
            'medio' => 5,
            'largo' => 7,
            'larguisimo' => 10,
            default => 4,
        };
        $questions = [];
        for ($i = 1; $i <= $count; $i++) {
            $questions[] = "Pregunta $i: Describe un elemento importante del cuento.";
        }
        return $questions;
    }
}
