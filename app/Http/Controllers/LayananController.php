<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;

class LayananController extends Controller
{
    public function public()
    {
        $layanans = Layanan::latest()->get();

        return view('layanans.index', compact('layanans'));
    }

    public function index()
    {
        $layanans = Layanan::latest()->get();

        return view('admin.layanans.index', compact('layanans'));
    }
}