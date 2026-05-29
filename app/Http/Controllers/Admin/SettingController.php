<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first() ?? new Setting();
        return view('admin.setting', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'latar_beranda' => ['nullable', 'image', 'max:4096'],
            'latar_kegiatan' => ['nullable', 'image', 'max:4096'],
            'latar_galeri' => ['nullable', 'image', 'max:4096'],
            'latar_layanan' => ['nullable', 'image', 'max:4096'],
            'latar_profil' => ['nullable', 'image', 'max:4096'],
        ]);

        $setting = Setting::first() ?? new Setting();
        $fields = ['latar_beranda', 'latar_kegiatan', 'latar_galeri', 'latar_layanan', 'latar_profil'];
        $data = [];

        foreach ($fields as $key) {
            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $filename = $this->imageName($file);
                $file->move($this->rootImagePath(), $filename);
                $data[$key] = $filename;
            }
        }

        if ($data) {
            $setting->fill($data);
            $setting->save();
        }

        return back()->with('success', 'Pengaturan berhasil disimpan');
    }

    private function imageName($file): string
    {
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        return time().'_'.Str::slug($name).'_'.Str::random(6).'.'.$file->getClientOriginalExtension();
    }
}
