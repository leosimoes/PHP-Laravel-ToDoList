<?php

namespace Database\Seeders;

use App\Models\Task;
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
        $administrador = User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@todolist.com',
            'password' => bcrypt('senhaadm'),
            'role' => 'admin',
        ]);

        $mantenedor = User::factory()->create([
            'name' => 'Mantenedor',
            'email' => 'mantenedor@todolist.com',
            'password' => bcrypt('senhamnt'),
            'role' => 'maintainer',
        ]);

        $usuario = User::factory()->create([
            'name' => 'Usuário',
            'email' => 'usuario@todolist.com',
            'password' => bcrypt('senhauser'),
            'role' => 'user',
        ]);

        // User::factory(10)->create(); // Create others 10 users

        Task::create([
            'name' => 'Administrar o sistema',
            'description' => 'Tarefa contínua de administração...',
            'status' => 'open',
            'author_id' => $administrador->id,
            'assignee_id' => $administrador->id,
        ]);

        Task::create([
            'name' => 'Manter o sistema',
            'description' => 'Tarefa contínua de manutenção...',
            'status' => 'open',
            'author_id' => $administrador->id,
            'assignee_id' => $mantenedor->id,
        ]);

        Task::create([
            'name' => 'Verificar credenciais e acesso ao sistema',
            'description' => 'Fazer login e visualizar tarefas.',
            'status' => 'closed',
            'author_id' => $administrador->id,
            'assignee_id' => $usuario->id,
        ]);

        // Task::factory(10)->create();  // Create others 10 tasks

    }
}
