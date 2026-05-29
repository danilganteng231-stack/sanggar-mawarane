<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Galeri;

class GaleriController extends Controller
{
    public function index()
    {
        $setting = Setting::first() ?? new Setting();
        $galeris = Galeri::orderBy('id', 'desc')->get();
        return view('galeris.index', compact('setting', 'galeris'));
    }

    public function show($id)
    {
        $setting = Setting::first() ?? new Setting();
        $galeri = Galeri::findOrFail($id);

        return view('galeris.show', compact('setting', 'galeri'));
    }
}
