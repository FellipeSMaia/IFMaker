<?php

namespace Database\Seeders;

use App\Models\Monitor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class MonitorSeeder extends Seeder
{
    public function run(): void
    {
        $monitores = [
            [
                'matricula' => 'MON-001',
                'nome' => 'Monitor João Silva',
                'email' => 'joao.monitor@example.com',
                'password_env' => 'MONITOR_1_INITIAL_PASSWORD',
            ],
            [
                'matricula' => 'MON-002',
                'nome' => 'Monitora Ana Costa',
                'email' => 'ana.monitor@example.com',
                'password_env' => 'MONITOR_2_INITIAL_PASSWORD',
            ],
        ];

        foreach ($monitores as $dados) {
            $monitor = Monitor::withTrashed()
                ->firstOrNew([
                    'matricula' => $dados['matricula'],
                ]);

            // Preserva a conta e a senha já existentes.
            if ($monitor->exists) {
                if ($monitor->trashed()) {
                    $monitor->restore();
                }

                continue;
            }

            $senha = env($dados['password_env']);

            if (empty($senha)) {
                if (app()->environment('testing', 'local') || !env('RENDER')) {
                    $senha = 'password123';
                } else {
                    throw new RuntimeException(
                        "Configure {$dados['password_env']} no ambiente."
                    );
                }
            }

            $monitor->nome = $dados['nome'];
            $monitor->email = $dados['email'];
            $monitor->senha = Hash::make($senha);
            $monitor->status = true;
            $monitor->email_verified_at = now();

            $monitor->save();
        }

        $this->command?->info(
            'Contas iniciais dos monitores verificadas.'
        );
    }
}
