<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'email' => 'admin@ifmaker.com',
                'name' => 'Administrador IFMaker',
                'admin' => true,
            ],
            [
                'email' => 'professor@ifmaker.com',
                'name' => 'Prof. Carlos Eduardo',
                'admin' => true,
            ],
            [
                'email' => 'test@example.com',
                'name' => 'Usuário Teste',
                'admin' => true,
            ],
        ];

        foreach ($users as $data) {
            $user = User::withTrashed()
                ->firstOrNew(['email' => $data['email']]);

            // Não redefinir a senha de uma conta existente.
            if ($user->exists) {
                if ($user->trashed()) {
                    $user->restore();
                }

                continue;
            }

            $user->name = $data['name'];

            if ($data['admin']) {
                $password = env('ADMIN_INITIAL_PASSWORD');

                if (empty($password)) {
                    if (app()->environment('testing', 'local') || !env('RENDER')) {
                        $password = 'password';
                    } else {
                        throw new RuntimeException(
                            'Configure ADMIN_INITIAL_PASSWORD no Render.'
                        );
                    }
                }

                $user->password = Hash::make($password);
            } else {
                // Senha aleatória para contas novas não administrativas.
                $user->password = Hash::make(
                    bin2hex(random_bytes(32))
                );
            }

            $user->email_verified_at = now();
            $user->save();
        }

        $this->command?->info(
            'Usuários iniciais verificados sem redefinir senhas existentes.'
        );
    }
}
