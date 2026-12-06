<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new \RuntimeException('The TechFix demo users may only be seeded in local or testing environments.');
        }

        User::updateOrCreate(['email' => 'admin@techfix.local'], [
            'name' => 'Administrador TechFix',
            'role' => 'admin',
            'password' => Hash::make('Admin@12345'),
        ]);

        User::updateOrCreate(['email' => 'tecnico@techfix.local'], [
            'name' => 'Técnico TechFix',
            'role' => 'technician',
            'password' => Hash::make('Tecnico@12345'),
        ]);
    }
}
