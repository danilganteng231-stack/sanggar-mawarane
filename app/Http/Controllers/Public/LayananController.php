<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Layanan;

class LayananController extends Controller
{
    public function index()
    {
        $setting = Setting::first() ?? new Setting();
        $layanans = Layanan::orderBy('id', 'desc')->get();
        return view('layanans.index', compact('setting', 'layanans'));
    }
}
