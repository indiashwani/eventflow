<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
        $this->get('/org/royal-events')->assertStatus(200);
        $this->get('/org/royal-events/event/india-saas-ai-summit-2027')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/scanner/login')->assertStatus(200);
    }
}
