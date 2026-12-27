<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            ['nama_role' => 'owner', 'keterangan_hak_akses' => 'Akses penuh seluruh sistem'],
            ['nama_role' => 'guru', 'keterangan_hak_akses' => 'Akses jurnal & presensi siswa'],
            ['nama_role' => 'CSO', 'keterangan_hak_akses' => 'Akses pendaftaran & pembayaran'],
            ['nama_role' => 'marketing', 'keterangan_hak_akses' => 'Akses promosi & prospek'],
            ['nama_role' => 'team project', 'keterangan_hak_akses' => 'Akses konten video siswa'],
        ]);

        // Insert Master Instrumen
        DB::table('instrumens')->insert([
            ['nama_instrumen' => 'Drum'],
            ['nama_instrumen' => 'Vokal'],
            ['nama_instrumen' => 'Piano'],
            ['nama_instrumen' => 'Biola'],
            ['nama_instrumen' => 'Gitar'],
        ]);
    }
}
