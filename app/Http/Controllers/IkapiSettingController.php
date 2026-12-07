<?php

namespace App\Http\Controllers;

use App\Models\IkapiSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class IkapiSettingController extends Controller
{
    public function index()
    {
        $setting = IkapiSetting::current();

        return view('pages.ikapi-setting.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'nomor_anggota' => 'nullable|string|max:120',
            'nama_penerbit' => 'nullable|string|max:200',
            'masa_berlaku' => 'nullable|string|max:120',
            'deskripsi' => 'nullable|string|max:600',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $setting = IkapiSetting::current();
        $data = [
            'judul' => $validated['judul'],
            'nomor_anggota' => $validated['nomor_anggota'] ?? null,
            'nama_penerbit' => $validated['nama_penerbit'] ?? null,
            'masa_berlaku' => $validated['masa_berlaku'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('gambar')) {
            if ($setting->gambar && $setting->gambar !== 'uploads/ikapi/tanda-anggota-ikapi.jpg' && file_exists(public_path($setting->gambar))) {
                @unlink(public_path($setting->gambar));
            }
            $dir = public_path('uploads/ikapi');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('gambar');
            $filename = 'ikapi-' . Str::random(24) . '.' . strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $file->move($dir, $filename);
            $data['gambar'] = 'uploads/ikapi/' . $filename;
        }

        $setting->update($data);

        return redirect()->route('ikapi-setting.index')->with('success', 'Data Tanda Anggota IKAPI berhasil diperbarui.');
    }
}
