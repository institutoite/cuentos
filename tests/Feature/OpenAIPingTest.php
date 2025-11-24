<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OpenAIPingTest extends TestCase
{
    /** @test */
    public function ping_endpoint_returns_ok_with_mocked_openai()
    {
        Http::fake([
            'https://api.openai.com/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'OK']]
                ],
                'model' => 'mock-model',
                'usage' => [
                    'prompt_tokens' => 5,
                    'completion_tokens' => 2,
                    'total_tokens' => 7,
                ],
            ], 200)
        ]);

        $response = $this->get('/openai/ping');
        $response->assertStatus(200)
                 ->assertJson([
                     'ok' => true,
                     'reply' => 'OK'
                 ]);
    }
}
