<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Galeri;

class GaleriController extends Controller
{

    public function index()
    {

        $galeris = Galeri::latest()->get();

        return view(
            'admin.galeris.index',
            compact('galeris')
        );

    }

    public function create()
    {

        return view('admin.galeris.create');

    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['required', 'image', 'max:4096'],
        ]);

        $gambar = null;

        if($request->hasFile('gambar')){

            $gambar = $this->imageName($request->file('gambar'));

            $request->file('gambar')->move(
                public_path('img'),
                $gambar
            );

        }

        Galeri::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar
        ]);

        return redirect('/admin/galeris');

    }

    public function edit($id)
    {

        $galeri = Galeri::findOrFail($id);

        return view(
            'admin.galeris.edit',
            compact('galeri')
        );

    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'max:4096'],
        ]);

        $galeri = Galeri::findOrFail($id);

        if($request->hasFile('gambar')){

            $gambar = $this->imageName($request->file('gambar'));

            $request->file('gambar')->move(
                public_path('img'),
                $gambar
            );

            $galeri->update([
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'gambar' => $gambar
            ]);

        } else {

            $galeri->update([
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi
            ]);

        }

        return redirect('/admin/galeris');

    }

    private function imageName($file): string
    {
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        return time().'_'.Str::slug($name).'_'.Str::random(6).'.'.$file->getClientOriginalExtension();
    }

    public function destroy($id)
    {

        $galeri = Galeri::findOrFail($id);

        $galeri->delete();

        return redirect('/admin/galeris');

    }

}
