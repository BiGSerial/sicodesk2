<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserDelegation;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserProfileSeeder extends Seeder
{
    public function run(): void
    {
        $users = collect([
            ['name' => 'Ana Duarte', 'email' => 'ana.duarte@sicodesk.com', 'role' => 'gestor', 'manager' => null],
            ['name' => 'Juliana Martins', 'email' => 'juliana.martins@sicodesk.com', 'role' => 'gestor_geral', 'manager' => null],
            ['name' => 'Bruno Azevedo', 'email' => 'bruno.azevedo@sicodesk.com', 'role' => 'admin', 'manager' => null],
            ['name' => 'Paulo Sousa', 'email' => 'paulo.sousa@sicodesk.com', 'role' => 'atendente', 'manager' => 'ana.duarte@sicodesk.com'],
            ['name' => 'Camila Ribeiro', 'email' => 'camila.ribeiro@sicodesk.com', 'role' => 'gestor', 'manager' => 'juliana.martins@sicodesk.com'],
            ['name' => 'Helena Goodman', 'email' => 'helena.goodman@sicodesk.com', 'role' => 'atendente', 'manager' => 'camila.ribeiro@sicodesk.com'],
            ['name' => 'Mattie Fox', 'email' => 'mattie.fox@sicodesk.com', 'role' => 'atendente', 'manager' => 'camila.ribeiro@sicodesk.com'],
            ['name' => 'Virgie Hines', 'email' => 'virgie.hines@sicodesk.com', 'role' => 'usuario', 'manager' => 'ana.duarte@sicodesk.com'],
        ]);

        $lookup = [];

        $users->each(function ($userData) use (&$lookup) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                ],
            );

            $lookup[$userData['email']] = $user->id;
        });

        $users->each(function ($userData) use ($lookup) {
            $userId = $lookup[$userData['email']];
            $managerId = $userData['manager'] ? ($lookup[$userData['manager']] ?? null) : null;

            UserProfile::updateOrCreate(
                ['user_id' => $userId],
                [
                    'access_level' => $userData['role'],
                    'manager_id' => $managerId,
                    'can_create_ticket' => true,
                    'can_triage' => in_array($userData['role'], ['admin', 'gestor', 'gestor_geral', 'atendente']),
                    'can_transfer' => in_array($userData['role'], ['admin', 'gestor', 'gestor_geral']),
                    'can_update_ticket' => in_array($userData['role'], ['admin', 'gestor', 'gestor_geral', 'atendente']),
                    'can_change_priority' => in_array($userData['role'], ['admin', 'gestor', 'gestor_geral']),
                    'can_reassign' => in_array($userData['role'], ['admin', 'gestor_geral']),
                    'can_approve' => in_array($userData['role'], ['admin', 'gestor_geral']),
                ]
            );
        });

        // Example delegation: Paulo substituindo Helena por uma semana
        $pauloId = $lookup['paulo.sousa@sicodesk.com'];
        $helenaId = $lookup['helena.goodman@sicodesk.com'];

        UserDelegation::updateOrCreate(
            [
                'principal_user_id' => $helenaId,
                'substitute_user_id' => $pauloId,
                'starts_at' => now()->subDay(),
            ],
            [
                'ends_at' => now()->addDays(6),
                'active' => true,
            ]
        );
    }
}
