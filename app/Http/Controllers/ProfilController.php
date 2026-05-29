<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class ProfilController extends Controller
{
    public function index()
    {
        $setting = Setting::first() ?? new Setting();

        return view('profil', compact('setting'));
    }
}
