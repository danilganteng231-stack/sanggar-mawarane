<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\Kegiatan;
use App\Models\Layanan;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        $totalBackground = 0;

        if ($setting) {
            $totalBackground = collect([
                $setting->latar_beranda,
                $setting->latar_kegiatan,
                $setting->latar_galeri,
                $setting->latar_layanan,
                $setting->latar_profil,
            ])->filter(fn ($value) => $value && $value !== 'default.jpg')->count();
        }

        return view('admin.dashboard', [
            'totalKegiatan' => Kegiatan::count(),
            'totalGaleri' => Galeri::count(),
            'totalLayanan' => Layanan::count(),
            'totalBackground' => $totalBackground,
        ]);
    }
}
