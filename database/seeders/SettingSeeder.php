<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pengaturan')->insert([
            'latar_beranda' => 'default.jpg',
            'latar_kegiatan' => 'default.jpg',
            'latar_galeri' => 'default.jpg',
            'latar_layanan' => 'default.jpg',
            'latar_profil' => 'default.jpg',
            'dibuat_pada' => now(),
            'diperbarui_pada' => now(),
        ]);
    }
}
