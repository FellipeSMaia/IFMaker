<?php

namespace Database\Seeders;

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
        $this->call([
            UserSeeder::class,
            MonitorSeeder::class,
            DadosTesteSeeder::class,
        ]);

        if ($this->command) {
            $this->command->newLine();
            $this->command->info('================================================================');
            $this->command->info(' CREDENCIAIS DE ACESSO DO SISTEMA:');
            $this->command->info('----------------------------------------------------------------');
            $this->command->line(' [Administradores]');
            $this->command->line('  • admin@ifmaker.com      | Senha: password');
            $this->command->line('  • professor@ifmaker.com  | Senha: password');
            $this->command->line('  • test@example.com       | Senha: password');
            $this->command->newLine();
            $this->command->line(' [Monitores]');
            $this->command->line('  • joao.monitor@example.com | Senha: password123 (Matrícula: MON-001)');
            $this->command->line('  • ana.monitor@example.com  | Senha: password123 (Matrícula: MON-002)');
            $this->command->info('================================================================');
            $this->command->newLine();
        }
    }
}
