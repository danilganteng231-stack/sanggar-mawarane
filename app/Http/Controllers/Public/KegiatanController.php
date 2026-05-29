<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Kegiatan;

class KegiatanController extends Controller
{
    public function index()
    {
        $setting = Setting::first() ?? new Setting();
        $kegiatans = Kegiatan::orderBy('id', 'desc')->get();
        return view('kegiatans.index', compact('setting', 'kegiatans'));
    }

    public function show($id)
    {
        $setting = Setting::first() ?? new Setting();
        $kegiatan = Kegiatan::findOrFail($id);

        return view('kegiatans.show', compact('setting', 'kegiatan'));
    }
}
