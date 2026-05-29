<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admin')->updateOrInsert([
            'nama_pengguna' => 'admin',
        ], [
            'kata_sandi' => Hash::make('admin123'),
            'nama' => 'Administrator',
            'diperbarui_pada' => now(),
            'dibuat_pada' => now(),
        ]);
    }
}
