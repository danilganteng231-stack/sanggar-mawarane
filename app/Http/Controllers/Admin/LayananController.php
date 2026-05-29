<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Layanan;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::latest()->get();

        return view('admin.layanans.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.layanans.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'gambar' => ['required', 'image', 'max:4096'],
        ]);

        $gambar = time().'_'.$request->file('gambar')->getClientOriginalName();

        $request->file('gambar')->move(public_path('uploads'), $gambar);

        $data['gambar'] = $gambar;
        Layanan::create($data);

        return redirect()->route('admin.layanans.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);

        return view('admin.layanans.edit', compact('layanan'));
    }

    public function update(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'gambar' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('gambar')) {

            $gambar = time().'_'.$request->file('gambar')->getClientOriginalName();

            $request->file('gambar')->move(public_path('uploads'), $gambar);

            $data['gambar'] = $gambar;
        } else {
            unset($data['gambar']);
        }

        $layanan->update($data);

        return redirect()->route('admin.layanans.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);

        $layanan->delete();

        return redirect()->route('admin.layanans.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
