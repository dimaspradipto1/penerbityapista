<?php

namespace App\Http\Controllers;

use App\Models\PaketPenerbitan;
use Illuminate\Http\Request;

class PaketPenerbitanController extends Controller
{
    public function index()
    {
        PaketPenerbitan::ensureReady();
        $pakets = PaketPenerbitan::orderBy('urutan')->orderBy('id')->get();

        return view('pages.paket-penerbitan.index', compact('pakets'));
    }

    public function store(Request $request)
    {
        PaketPenerbitan::ensureReady();
        $data = $this->validatePayload($request);
        PaketPenerbitan::create($data);

        return redirect()->route('paket-penerbitan.index')
            ->with('success', 'Paket penerbitan berhasil ditambahkan.');
    }

    public function update(Request $request, PaketPenerbitan $paketPenerbitan)
    {
        $data = $this->validatePayload($request);
        $paketPenerbitan->update($data);

        return redirect()->route('paket-penerbitan.index')
            ->with('success', 'Paket penerbitan "' . $paketPenerbitan->nama_paket . '" berhasil diperbarui.');
    }

    public function destroy(PaketPenerbitan $paketPenerbitan)
    {
        $nama = $paketPenerbitan->nama_paket;
        $paketPenerbitan->delete();

        return redirect()->route('paket-penerbitan.index')
            ->with('success', 'Paket penerbitan "' . $nama . '" berhasil dihapus.');
    }

    private function validatePayload(Request $request): array
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:120',
            'subjudul' => 'nullable|string|max:150',
            'harga' => 'required|integer|min:0',
            'badge' => 'nullable|string|max:80',
            'keterangan_cetak' => 'nullable|string|max:1000',
            'fasilitas_text' => 'required|string',
            'urutan' => 'nullable|integer|min:1|max:999',
        ]);

        $lines = preg_split('/\r\n|\r|\n/', (string) $validated['fasilitas_text']);
        $fasilitas = array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));

        return [
            'nama_paket' => $validated['nama_paket'],
            'subjudul' => $validated['subjudul'] ?? null,
            'harga' => (int) $validated['harga'],
            'badge' => $validated['badge'] ?? null,
            'keterangan_cetak' => $validated['keterangan_cetak'] ?? null,
            'termasuk_hki' => $request->boolean('termasuk_hki'),
            'fasilitas' => $fasilitas,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'urutan' => (int) ($validated['urutan'] ?? 1),
        ];
    }
}
