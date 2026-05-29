<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeri;

class GaleriController extends Controller
{
    public function public()
    {
        $galeris = Galeri::latest()->get();

        return view('galeris.index', compact('galeris'));
    }

    public function index()
    {
        $galeris = Galeri::latest()->get();

        return view('admin.galeris.index', compact('galeris'));
    }
}