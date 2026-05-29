<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use Illuminate\Database\Seeder;

class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
        $dataPath = storage_path('app/kegiatans.json');
        if (file_exists($dataPath)) {
            $data = json_decode(file_get_contents($dataPath), true);
            foreach ($data as $item) {
                Kegiatan::create([
                    'judul' => $item['judul'] ?? 'Untitled',
                    'deskripsi' => $item['deskripsi'] ?? '',
                    'gambar' => $item['gambar'] ?? '',
                    'tanggal' => $item['tanggal'] ?? now()->format('Y-m-d'),
                ]);
            }
        }
    }
}
