<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        config(['services.divisas.url' => 'https://rates.test/latest']);
        Http::fake(['*' => Http::response(['rates' => ['COP' => 4000]], 200)]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Catálogo de relojes')
            ->assertSee('Aún no hay relojes registrados en el catálogo.');
    }
}
