<?php

namespace App\Http\Controllers;

use App\DataTables\BannerDataTable;
use App\Http\Requests\BannerRequest;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BannerController extends Controller
{
    /**
     * Tampilkan daftar banner via DataTables.
     */
    public function index(BannerDataTable $dataTables)
    {
        return $dataTables->render('pages.banner.index');
    }

    /**
     * Tampilkan form tambah banner.
     */
    public function create(): View
    {
        return view('pages.banner.create');
    }

    /**
     * Simpan banner baru ke storage dan database.
     */
    public function store(BannerRequest $request): RedirectResponse
    {
        $path = $this->storeBannerToPublic($request->file('foto'));

        Banner::create([
            'judul' => $request->judul,
            'url' => $path,
            'urutan' => $request->urutan ?? 0,
            'aktif' => $request->has('aktif') ? true : false,
        ]);

        alert()->success('Berhasil!', 'Banner berhasil ditambahkan.');

        return redirect()->route('banner.index');
    }

    /**
     * Tampilkan form edit banner.
     */
    public function edit(Banner $banner): View
    {
        return view('pages.banner.edit', compact('banner'));
    }

    /**
     * Update data banner.
     */
    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $data = [
            'judul' => $request->judul,
            'urutan' => $request->urutan ?? 0,
            'aktif' => $request->has('aktif') ? true : false,
        ];

        if ($request->hasFile('foto')) {
            $this->deleteBannerFile($banner->url);
            $data['url'] = $this->storeBannerToPublic($request->file('foto'));
        }

        $banner->update($data);

        alert()->success('Berhasil!', 'Banner berhasil diperbarui.');

        return redirect()->route('banner.index');
    }

    /**
     * Hapus banner dari storage dan database.
     */
    public function destroy(Banner $banner): RedirectResponse
    {
        $this->deleteBannerFile($banner->url);

        $banner->delete();

        alert()->success('Berhasil!', 'Banner berhasil dihapus.');

        return redirect()->route('banner.index');
    }

    private function storeBannerToPublic($file): string
    {
        $dir = public_path('uploads/banners');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $filename = Str::random(32) . '.' . strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $file->move($dir, $filename);

        return 'uploads/banners/' . $filename;
    }

    private function deleteBannerFile(?string $path): void
    {
        if (empty($path)) {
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
