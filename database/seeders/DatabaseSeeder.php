<?php

namespace Database\Seeders;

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
        // Cria usuários com papéis aleatórios
        User::factory()->create([
            'name' => 'Admin Example',
            'email' => 'admin@example.com',
            'role' => 'admin', // Define explicitamente como administrador
        ]);

        User::factory()->create([
            'name' => 'Maintainer Example',
            'email' => 'maintainer@example.com',
            'role' => 'maintainer', // Define explicitamente como maintainer
        ]);

        User::factory(10)->create(); // Outros usuários com papéis aleatórios
    }
}
