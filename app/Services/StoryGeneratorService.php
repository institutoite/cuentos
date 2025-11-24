<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        $questions = $this->generateQuestions($storyText, $length, $profile);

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
            'microcuento' => 'Escribe un microcuento de 1 párrafo.',
            'muycorto' => 'Escribe un muy corto cuento de 1-2 párrafos.',
            'corto' => 'Escribe un cuento de hasta ~3 párrafos.',
            'medio' => 'Escribe un cuento de 5-6 párrafos.',
            'mediano' => 'Escribe un cuento de 5-6 párrafos.',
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
        $temperature = (float) config('openai.temperature', 0.8);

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

    /**
     * Genera una imagen relacionada al cuento usando la API de OpenAI (si está disponible).
     * Retorna array con keys: 'url' o 'b64' o 'error'.
     */
    public function generateImage(string $storyText, array $profile = [], string $size = '1024x1024'): array
    {
        $apiKey = env('OPENAI_API_KEY');
        if (!$apiKey) {
            return ['error' => 'Falta OPENAI_API_KEY'];
        }

        $name = $profile['nombre'] ?? 'el protagonista';
        // Prompt mejorado: estilo acuarela, composición centrada, alta resolución, apto para imprimir
        $summary = mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($storyText))), 0, 300);
        $prompt = "Ilustración en estilo acuarela infantil, colores suaves y composición centrada, apta para niños, sin elementos violentos. Representa una escena clave del cuento protagonizada por $name, con énfasis en emoción y escenario descriptivo. Evita texto en la imagen. Resumen: $summary";

        try {
            $response = Http::withToken($apiKey)->post('https://api.openai.com/v1/images/generations', [
                'prompt' => $prompt,
                'n' => 1,
                'size' => $size,
            ]);

            if ($response->failed()) {
                return ['error' => 'API: '.$response->status().' '.$response->body()];
            }

            $data = $response->json();
            // Puede devolver data[0].b64_json o data[0].url dependiendo de la versión
            if (!empty($data['data'][0]['b64_json'])) {
                $b64 = $data['data'][0]['b64_json'];
                $bin = base64_decode($b64);
                $filename = 'story_images/'.Str::uuid()->toString().'.png';
                Storage::disk('public')->put($filename, $bin);
                return ['url' => Storage::url($filename)];
            }
            if (!empty($data['data'][0]['url'])) {
                // descargar y guardar localmente
                $imgRes = Http::get($data['data'][0]['url']);
                if ($imgRes->ok()) {
                    $bin = $imgRes->body();
                    $filename = 'story_images/'.Str::uuid()->toString().'.png';
                    Storage::disk('public')->put($filename, $bin);
                    return ['url' => Storage::url($filename)];
                }
                return ['error' => 'No se pudo descargar la imagen remota.'];
            }

            return ['error' => 'Respuesta inesperada de la API.'];
        } catch (\Throwable $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Genera un título apropiado a partir del texto y perfil.
     */
    public function generateTitle(string $storyText, array $profile = []): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', strip_tags($storyText)));
        if (empty($clean)) return 'Cuento';

        // intentar usar el nombre del protagonista
        $name = $profile['nombre'] ?? null;
        if ($name) {
            return "Las aventuras de $name";
        }

        // tomar la primera frase corta
        $sentences = preg_split('/(?<=[.!?])\s+/', $clean);
        $first = $sentences[0] ?? $clean;
        $words = preg_split('/\s+/', $first);
        $title = implode(' ', array_slice($words, 0, 6));
        $title = trim($title);
        if (mb_strlen($title) < mb_strlen($first)) $title .= '...';
        return ucfirst($title);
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

    protected function generateQuestions(string $story, string $length, array $profile): array
    {
        $count = match($length) {
            'microcuento' => 1,
            'muycorto' => 2,
            'corto' => 3,
            'medio' => 5,
            'mediano' => 5,
            'largo' => 7,
            'larguisimo' => 10,
            default => 4,
        };

        // Asegurar un mínimo de 5 preguntas en todos los casos
        $count = max($count, 5);

        // Prepare a short clean snippet from the story
        $clean = trim(preg_replace('/\s+/', ' ', strip_tags($story)));
        $snippet = mb_substr($clean, 0, 120);
        $name = $profile['nombre'] ?? 'el protagonista';

        $templates = [
            "Pregunta {i}: ¿Quién es el personaje principal y qué desea?",
            "Pregunta {i}: ¿Dónde ocurre la historia? Describe el lugar.",
            "Pregunta {i}: ¿Cuál es el conflicto o problema principal en el cuento?",
            "Pregunta {i}: ¿Cómo se siente {nombre} en algún momento importante? Explica por qué.",
            "Pregunta {i}: Observa este fragmento: «{snippet}». ¿Por qué es importante en la historia?",
            "Pregunta {i}: ¿Cuál fue tu parte favorita del cuento y por qué?",
            "Pregunta {i}: Menciona una lección o moraleja que aprendiste del cuento.",
            "Pregunta {i}: ¿Qué crees que pasará después del final del cuento?",
            "Pregunta {i}: Describe a un personaje secundario y su papel en la historia.",
            "Pregunta {i}: Enumera una palabra nueva que aprendiste y explícale su significado.",
        ];

        $questions = [];
        $templatesCount = count($templates);
        for ($i = 1; $i <= $count; $i++) {
            $t = $templates[($i - 1) % $templatesCount];
            $q = str_replace(['{i}', '{snippet}', '{nombre}'], [$i, $snippet, $name], $t);
            $questions[] = $q;
        }

        return $questions;
    }
}
