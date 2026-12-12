<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            ['name' => 'Pegawai 2', 'email' => 'pegawai2@gmail.com'],
            ['name' => 'Pegawai 3', 'email' => 'pegawai3@gmail.com'],
        ];

        foreach ($daftar as $d) {
            // Password di-hash otomatis oleh model (cast 'hashed').
            User::updateOrCreate(
                ['email' => $d['email']],
                [
                    'name' => $d['name'],
                    'password' => 'pegawai123',
                    'role' => 'pegawai',
                    'poin' => 0,
                ]
            );
        }
    }
}