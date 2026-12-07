<?php

namespace App\Http\Controllers;

use App\DataTables\LayananTerkaitDataTable;
use App\Http\Requests\LayananTerkaitRequest;
use App\Http\Requests\LayananTerkaitSettingRequest;
use App\Models\LayananTerkait;
use App\Models\LayananTerkaitSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LayananTerkaitController extends Controller
{
    /**
     * Tampilkan data layanan terkait dan setting header.
     */
    public function index(LayananTerkaitDataTable $dataTable)
    {
        $setting = LayananTerkaitSetting::firstOrCreate(
            ['id' => 1],
            [
                'judul_seksi' => 'BUKU TERBARU',
                'subjudul_seksi' => 'Koleksi buku ajar, buku referensi, monograf, dan book chapter terbaru ber-ISBN terbitan Penerbit Yapista Ibnu Sina.',
            ]
        );

        return $dataTable->render('pages.layanan-terkait.index', compact('setting'));
    }

    /**
     * Update pengaturan Judul & Deskripsi Header Seksi Layanan Terkait.
     */
    public function updateSetting(LayananTerkaitSettingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $setting = LayananTerkaitSetting::firstOrCreate(['id' => 1]);
        $setting->update($validated);

        alert()->success('Berhasil!', 'Pengaturan Judul & Deskripsi Seksi Buku Terbaru berhasil disimpan.');

        return redirect()->route('layanan-terkait.index');
    }

    /**
     * Tampilkan form tambah layanan terkait.
     */
    public function create(): View
    {
        $nextUrutan = (LayananTerkait::max('urutan') ?? 0) + 1;

        return view('pages.layanan-terkait.create', compact('nextUrutan'));
    }

    /**
     * Simpan data layanan terkait baru.
     */
    public function store(LayananTerkaitRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $url = trim($validated['url']);
        if (! str_starts_with($url, 'http://') && ! str_starts_with($url, 'https://') && ! str_starts_with($url, '/') && ! str_starts_with($url, '#')) {
            $url = 'https://'.$url;
        }

        $data = [
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'url' => $url,
            'icon' => $validated['icon'] ?? 'bi-link-45deg',
            'urutan' => $validated['urutan'] ?? ((LayananTerkait::max('urutan') ?? 0) + 1),
            'is_active' => $request->has('is_active') ? true : false,
        ];

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->storeCoverToPublic($request->file('logo'));
        }

        LayananTerkait::create($data);

        alert()->success('Berhasil!', 'Buku Terbaru berhasil ditambahkan.');

        return redirect()->route('layanan-terkait.index');
    }

    /**
     * Tampilkan form edit data layanan terkait.
     */
    public function edit(LayananTerkait $layananTerkait): View
    {
        return view('pages.layanan-terkait.edit', compact('layananTerkait'));
    }

    /**
     * Update data layanan terkait.
     */
    public function update(LayananTerkaitRequest $request, LayananTerkait $layananTerkait): RedirectResponse
    {
        $validated = $request->validated();

        $url = trim($validated['url']);
        if (! str_starts_with($url, 'http://') && ! str_starts_with($url, 'https://') && ! str_starts_with($url, '/') && ! str_starts_with($url, '#')) {
            $url = 'https://'.$url;
        }

        $data = [
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'url' => $url,
            'icon' => $validated['icon'] ?? ($layananTerkait->icon ?: 'bi-link-45deg'),
            'urutan' => $validated['urutan'] ?? $layananTerkait->urutan,
            'is_active' => $request->has('is_active') ? true : false,
        ];

        if ($request->hasFile('logo')) {
            $this->deleteCoverFile($layananTerkait->logo);
            $data['logo'] = $this->storeCoverToPublic($request->file('logo'));
        }

        // Hapus logo jika dicentang hapus
        if ($request->boolean('remove_logo') && ! $request->hasFile('logo')) {
            $this->deleteCoverFile($layananTerkait->logo);
            $data['logo'] = null;
        }

        $layananTerkait->update($data);

        alert()->success('Berhasil!', 'Data Buku Terbaru berhasil diperbarui.');

        return redirect()->route('layanan-terkait.index');
    }

    /**
     * Hapus data buku terbaru.
     */
    public function destroy(LayananTerkait $layananTerkait): RedirectResponse
    {
        $this->deleteCoverFile($layananTerkait->logo);

        $layananTerkait->delete();

        alert()->success('Berhasil!', 'Data Buku Terbaru berhasil dihapus.');

        return redirect()->route('layanan-terkait.index');
    }

    private function storeCoverToPublic($file): string
    {
        $dir = public_path('uploads/buku-terbaru');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $filename = Str::random(32) . '.' . strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $file->move($dir, $filename);

        return 'uploads/buku-terbaru/' . $filename;
    }

    private function deleteCoverFile(?string $path): void
    {
        if (empty($path) || str_starts_with($path, 'assets/')) {
            return;
        }
        if (file_exists(public_path($path)) && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
