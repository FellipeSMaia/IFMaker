<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'email' => 'admin@ifmaker.com',
                'name' => 'Administrador IFMaker',
                'password' => Hash::make('password'),
            ],
            [
                'email' => 'professor@ifmaker.com',
                'name' => 'Prof. Carlos Eduardo',
                'password' => Hash::make('password'),
            ],
            [
                'email' => 'test@example.com',
                'name' => 'Usuário Teste',
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $data) {
            $user = User::withTrashed()->firstOrNew(['email' => $data['email']]);
            if ($user->trashed()) {
                $user->restore();
            }
            $user->name = $data['name'];
            $user->password = $data['password'];
            $user->email_verified_at = now();
            $user->save();
        }

        $this->command?->info('Usuários administradores sincronizados com sucesso.');
    }
}
