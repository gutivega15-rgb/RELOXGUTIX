<?php

namespace Tests\Feature;

use App\Models\Reloj;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ReloxGutixApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_exchange_rate_catalog_and_friendly_error(): void
    {
        config(['services.divisas.url' => 'https://rates.test/latest']);
        Http::fake([
            '*' => Http::sequence()
                ->push(['rates' => ['COP' => 4000.25]], 200)
                ->push([], 503),
        ]);

        Reloj::create([
            'nombre' => 'Classic Silver',
            'sku' => 'RG-CAS-001',
            'marca' => 'Casio',
            'precio_cop' => 400025,
            'stock' => 5,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('1 USD = 4.000,25 COP')
            ->assertSee('Classic Silver')
            ->assertSee('400.025 COP')
            ->assertSee('US$ 100.00');

        $this->get('/reloxgutix/trm')
            ->assertOk()
            ->assertSee('No fue posible consultar una tasa de cambio válida');
    }

    public function test_home_page_handles_exchange_api_connection_failure(): void
    {
        config(['services.divisas.url' => 'https://rates.test/latest']);
        Http::fake(function (ClientRequest $request): void {
            throw new ConnectionException('API unavailable');
        });

        Reloj::create([
            'nombre' => 'Classic Silver',
            'sku' => 'RG-CAS-001',
            'marca' => 'Casio',
            'precio_cop' => 400025,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('No fue posible consultar una tasa de cambio válida')
            ->assertSee('Conversión a USD no disponible');
    }

    public function test_public_index_can_filter_by_name_brand_or_sku(): void
    {
        Reloj::create([
            'nombre' => 'Classic Silver',
            'sku' => 'RG-CAS-001',
            'marca' => 'Casio',
            'precio_cop' => 189900,
        ]);
        Reloj::create([
            'nombre' => 'Automatic Blue',
            'sku' => 'RG-SEI-002',
            'marca' => 'Seiko',
            'precio_cop' => 1249900,
        ]);

        for ($i = 1; $i <= 9; $i++) {
            Reloj::create([
                'nombre' => "Sample Watch {$i}",
                'sku' => sprintf('RG-SAM-%03d', $i),
                'marca' => 'Sample',
                'precio_cop' => 100000 + $i,
            ]);
        }

        $this->getJson('/api/relojes?buscar=Casio')
            ->assertOk()
            ->assertJsonPath('data.0.sku', 'RG-CAS-001')
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/relojes?buscar=Classic')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/relojes?buscar=RG-SEI-002')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/relojes')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.total', 11)
            ->assertJsonPath('meta.per_page', 10);
    }

    public function test_login_token_protects_write_operations_and_allows_crud(): void
    {
        $this->postJson('/api/relojes', [
            'nombre' => 'Classic Silver',
            'sku' => 'RG-CAS-001',
            'marca' => 'Casio',
            'precio_cop' => 189900,
        ])->assertUnauthorized();

        $user = User::factory()->create([
            'email' => 'admin@reloxgutix.com',
            'password' => 'password123',
        ]);

        $login = $this->postJson('/api/login', [
            'email' => 'admin@reloxgutix.com',
            'password' => 'password123',
        ])->assertOk()->assertJsonStructure(['token']);

        $token = $login->json('token');
        $headers = ['Authorization' => 'Bearer '.$token];

        $create = $this->postJson('/api/relojes', [
            'nombre' => 'Classic Silver',
            'sku' => 'RG-CAS-001',
            'marca' => 'Casio',
            'precio_cop' => 189900,
            'stock' => 3,
        ], $headers)->assertCreated()->assertJsonPath('data.sku', 'RG-CAS-001');

        $id = $create->json('data.id');

        $this->getJson("/api/relojes/{$id}")
            ->assertOk()
            ->assertJsonPath('data.sku', 'RG-CAS-001');

        $this->putJson("/api/relojes/{$id}", [
            'nombre' => 'Classic Silver Updated',
            'sku' => 'RG-CAS-001',
            'marca' => 'Casio',
            'precio_cop' => 199900,
            'stock' => 3,
            'activo' => false,
        ], $headers)
            ->assertOk()
            ->assertJsonPath('data.nombre', 'Classic Silver Updated');

        $this->patchJson("/api/relojes/{$id}", ['stock' => 4], $headers)
            ->assertOk()
            ->assertJsonPath('data.stock', 4);

        $this->deleteJson("/api/relojes/{$id}", [], $headers)
            ->assertNoContent();

        $this->assertDatabaseMissing('relojes', ['id' => $id]);
        $this->assertDatabaseHas('personal_access_tokens', ['tokenable_id' => $user->id]);
    }

    public function test_login_rejects_invalid_credentials_and_store_validates_unique_sku(): void
    {
        User::factory()->create([
            'email' => 'admin@reloxgutix.com',
            'password' => 'password123',
        ]);

        $this->postJson('/api/login', [
            'email' => 'admin@reloxgutix.com',
            'password' => 'incorrect',
        ])->assertUnauthorized()->assertExactJson(['mensaje' => 'Credenciales inválidas']);

        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;
        $headers = ['Authorization' => 'Bearer '.$token];

        Reloj::create([
            'nombre' => 'Classic Silver',
            'sku' => 'RG-CAS-001',
            'marca' => 'Casio',
            'precio_cop' => 189900,
        ]);

        $this->postJson('/api/relojes', [
            'nombre' => 'Another Watch',
            'sku' => 'RG-CAS-001',
            'marca' => 'Casio',
            'precio_cop' => 100000,
            'stock' => -1,
        ], $headers)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['sku', 'stock']);
    }
}
