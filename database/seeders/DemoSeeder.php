<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    /**
     * Uporabniki za preizkušanje vlog in predstavitev.
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'Rene Stranščak', 'email' => 'skrbnik@herbarij.test', 'role' => Role::Skrbnik],
            ['name' => 'Luka Milost', 'email' => 'moderator@herbarij.test', 'role' => Role::Moderator],
            ['name' => 'Luka Dolenc', 'email' => 'uporabnik@herbarij.test', 'role' => Role::Uporabnik],
            ['name' => 'Nejc Vranič', 'email' => 'nejc@herbarij.test', 'role' => Role::Uporabnik],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('geslo123'),
                    'role' => $account['role'],
                    'email_verified_at' => now(),
                ],
            );
        }

        $this->command?->info('Ustvarjenih '.count($accounts).' uporabnikov (geslo: geslo123).');
    }
}
