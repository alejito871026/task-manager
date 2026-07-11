<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin Docente',
            'email' => 'admin@ejemplo.com',
            'rol' => 'admin',
        ]);

        $categorias = Category::factory(10)->create();

        Task::factory(50)->create([
            'user_id' => $user->id,
            'category_id' => $categorias->random()->id,
        ]);

        Task::factory(20)->create();
    }
}
