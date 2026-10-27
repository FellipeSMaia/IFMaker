<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'email' => 'admin@ifmaker.com',
                'name' => 'Administrador IFMaker',
            ],
            [
                'email' => 'professor@ifmaker.com',
                'name' => 'Prof. Carlos Eduardo',
            ],
            [
                'email' => 'test@example.com',
                'name' => 'Usuário Teste',
            ],
        ];

        foreach ($users as $data) {
            $user = User::withTrashed()
                ->firstOrNew(['email' => $data['email']]);

            if ($user->exists) {
                if ($user->trashed()) {
                    $user->restore();
                }

                continue;
            }

            $user->name = $data['name'];

            // Senha inicial apenas para contas novas.
            // Configure uma senha segura antes de criar contas em produção.
            $user->password = Hash::make(
                bin2hex(random_bytes(32))
            );

            $user->email_verified_at = now();
            $user->save();
        }

        $this->command?->info(
            'Usuários iniciais verificados sem redefinir senhas existentes.'
        );
    }
}
