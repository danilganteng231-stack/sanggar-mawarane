<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $dataPath = storage_path('app/galeris.json');
        if (file_exists($dataPath)) {
            $data = json_decode(file_get_contents($dataPath), true);
            foreach ($data as $item) {
                Galeri::create([
                    'judul' => $item['judul'] ?? 'Untitled',
                    'deskripsi' => $item['deskripsi'] ?? '',
                    'gambar' => $item['gambar'] ?? '',
                ]);
            }
        }
    }
}
