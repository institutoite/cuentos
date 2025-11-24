<?php

namespace Tests\Unit;

use App\Services\StoryGeneratorService;
use PHPUnit\Framework\TestCase;

class StoryGeneratorServiceTest extends TestCase
{
    public function test_generate_questions_always_at_least_five_for_microcuento()
    {
        $service = new StoryGeneratorService();

        $story = "Este es un microcuento de prueba. Una oración corta para tests.";
        $length = 'microcuento';
        $profile = ['nombre' => 'María'];

        // Llamar al método protegido usando Reflection
        $ref = new \ReflectionClass(StoryGeneratorService::class);
        $method = $ref->getMethod('generateQuestions');
        $method->setAccessible(true);

        $questions = $method->invokeArgs($service, [$story, $length, $profile]);

        $this->assertIsArray($questions);
        $this->assertGreaterThanOrEqual(5, count($questions), 'Se esperaba al menos 5 preguntas');
    }

    public function test_generate_questions_always_at_least_five_for_muycorto()
    {
        $service = new StoryGeneratorService();

        $story = "Pequeño cuento de prueba. Texto de ejemplo.";
        $length = 'muycorto';
        $profile = ['nombre' => 'Luis'];

        $ref = new \ReflectionClass(StoryGeneratorService::class);
        $method = $ref->getMethod('generateQuestions');
        $method->setAccessible(true);

        $questions = $method->invokeArgs($service, [$story, $length, $profile]);

        $this->assertIsArray($questions);
        $this->assertGreaterThanOrEqual(5, count($questions), 'Se esperaba al menos 5 preguntas');
    }
}
