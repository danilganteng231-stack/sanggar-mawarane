<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kegiatan;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::latest()->get();

        return view(
            'admin.kegiatans.index',
            compact('kegiatans')
        );
    }

    public function create()
    {
        return view('admin.kegiatans.create');
    }

    public function store(Request $request)
    {
        $gambar = '';

        if($request->hasFile('gambar')){

            $file = $request->file('gambar');

            $gambar = time().'_'.$file->getClientOriginalName();

            $file->move(
                public_path('uploads'),
                $gambar
            );
        }

        Kegiatan::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
            'gambar' => $gambar
        ]);

        return redirect('/admin/kegiatans');
    }

    public function edit($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        return view(
            'admin.kegiatans.edit',
            compact('kegiatan')
        );
    }

    public function update(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        if($request->hasFile('gambar')){

            $file = $request->file('gambar');

            $gambar = time().'_'.$file->getClientOriginalName();

            $file->move(
                public_path('uploads'),
                $gambar
            );

            $kegiatan->gambar = $gambar;
        }

        $kegiatan->judul = $request->judul;
        $kegiatan->deskripsi = $request->deskripsi;
        $kegiatan->tanggal = $request->tanggal;

        $kegiatan->save();

        return redirect('/admin/kegiatans');
    }

    public function delete($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $kegiatan->delete();

        return redirect('/admin/kegiatans');
    }
}