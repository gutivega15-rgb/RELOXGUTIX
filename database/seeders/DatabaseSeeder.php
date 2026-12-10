<?php

namespace Database\Seeders;

use App\Models\Reloj;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@reloxgutix.com'],
            [
                'name' => 'Administrador ReloxGutix',
                'password' => 'password123',
            ],
        );

        $relojes = [
            ['nombre' => 'Classic Silver', 'sku' => 'RG-CAS-001', 'marca' => 'Casio', 'precio_cop' => 189900, 'stock' => 15, 'activo' => true],
            ['nombre' => 'Automatic Blue', 'sku' => 'RG-SEI-002', 'marca' => 'Seiko', 'precio_cop' => 1249900, 'stock' => 8, 'activo' => true],
            ['nombre' => 'Eco Drive Sport', 'sku' => 'RG-CIT-003', 'marca' => 'Citizen', 'precio_cop' => 899900, 'stock' => 6, 'activo' => true],
            ['nombre' => 'Everytime Quartz', 'sku' => 'RG-TIS-004', 'marca' => 'Tissot', 'precio_cop' => 1799900, 'stock' => 4, 'activo' => true],
            ['nombre' => 'Bambino Classic', 'sku' => 'RG-ORI-005', 'marca' => 'Orient', 'precio_cop' => 759900, 'stock' => 10, 'activo' => true],
        ];

        foreach ($relojes as $reloj) {
            Reloj::updateOrCreate(
                ['sku' => $reloj['sku']],
                $reloj,
            );
        }
    }
}
