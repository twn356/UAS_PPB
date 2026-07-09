<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat test user untuk Flutter login
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
            ]
        );

        // Buat test member data
        \App\Models\Member::firstOrCreate(
            ['id_member' => 'M001'],
            [
                'id_member' => 'M001',
                'nama' => 'FAHRA RAGITA',
                'alamat' => 'Jln Dipatiukur 112-114',
                'kota' => 'Bandung',
                'kodepos' => '40132',
                'email' => 'fahra@example.com',
                'hp' => '08123456789',
            ]
        );

        $this->command->info('Test user dan member data berhasil dibuat!');
        $this->command->info('Email: test@example.com');
        $this->command->info('Password: password123');
    }
}
