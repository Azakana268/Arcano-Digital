<?php

namespace Tests\Feature;

use App\Models\TarotReading;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TarotReadingValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_deck_inexistente_devuelve_422_y_no_crea_lectura(): void
    {
        $response = $this->postJson('/api/readings', [
            'question' => '¿Qué me depara el futuro laboral este año?',
            'deck' => 'mazo_que_no_existe',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('deck');

        $this->assertDatabaseCount('tarot_readings', 0);
    }
}