<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_a_successful_response(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Chaque demande mérite une réponse claire.')
            ->assertSee('Tout le suivi, au même endroit')
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false);
    }
}
