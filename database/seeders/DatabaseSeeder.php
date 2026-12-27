<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staf;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Staf::create([
            'nama_lengkap'         => 'Saira Fadhila',
            'tanggal_lahir'        => '2005-05-20',
            'no_hp_staf'           => '081234567890',
            'alamat'               => 'Magelang',
            'spesialisasi'         => 'Customer Service Officer', // Memiliki hak akses tertinggi
            'status'               => 'Aktif',
            'email'                => 'adminbayde@gmail.com',
            'password'             => Hash::make('20050520'),
            'must_change_password' => true,
        ]);
    }
}