<?php

namespace Database\Seeders;

use App\Models\Monitor;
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
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Monitor::create([
            'nome' => 'Monitor João Silva',
            'matricula' => 'MON-001',
            'email' => 'joao.monitor@example.com',
            'senha' => bcrypt('password123'),
            'status' => true,
        ]);

        Monitor::create([
            'nome' => 'Monitor Ana Costa',
            'matricula' => 'MON-002',
            'email' => 'ana.monitor@example.com',
            'senha' => bcrypt('password123'),
            'status' => true,
        ]);
    }
}
