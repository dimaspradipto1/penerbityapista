<?php

namespace App\Http\Controllers;

use App\DataTables\PartnerDataTable;
use App\Http\Requests\PartnerRequest;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(PartnerDataTable $dataTable)
    {
        return $dataTable->render('pages.partner.index');
    }

    public function create(): View
    {
        return view('pages.partner.create');
    }

    public function store(PartnerRequest $request): RedirectResponse
    {
        $path = $request->hasFile('logo') ? $this->storeLogoToPublic($request->file('logo')) : null;

        $partner = Partner::create([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'logo' => $path,
            'urutan' => $request->urutan ?? 0,
            'aktif' => $request->has('aktif') ? true : false,
        ]);

        if ($request->filled('perjanjian_judul')) {
            $partner->agreements()->create([
                'jenis' => $request->input('perjanjian_jenis', 'MOU'),
                'judul' => $request->perjanjian_judul,
                'nomor' => $request->perjanjian_nomor,
                'deskripsi' => $request->perjanjian_deskripsi,
                'tanggal_mulai' => $request->perjanjian_tanggal_mulai,
                'tanggal_selesai' => $request->perjanjian_tanggal_selesai,
                'urutan' => 0,
                'aktif' => $request->has('perjanjian_aktif') ? true : false,
            ]);
            alert()->success('Berhasil!', 'Mitra dan dokumen kolaborasi berhasil ditambahkan.');
        } else {
            alert()->success('Berhasil!', 'Data mitra atau jejaring berhasil ditambahkan.');
        }

        return redirect()->route('partner.index');
    }

    public function edit(Partner $partner): View
    {
        $partner->load(['agreements' => function ($q) {
            $q->orderBy('urutan')->latest();
        }]);

        return view('pages.partner.edit', compact('partner'));
    }

    public function update(PartnerRequest $request, Partner $partner): RedirectResponse
    {
        $data = [
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'urutan' => $request->urutan ?? 0,
            'aktif' => $request->has('aktif') ? true : false,
        ];

        if ($request->hasFile('logo')) {
            $this->deleteLogoFile($partner->logo);
            $data['logo'] = $this->storeLogoToPublic($request->file('logo'));
        }

        $partner->update($data);

        alert()->success('Berhasil!', 'Data mitra atau jejaring berhasil diperbarui.');

        return redirect()->route('partner.index');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $logoPath = $partner->logo;
        $agreementPaths = $partner->agreements()->pluck('file_path')->filter()->all();

        $partner->delete();

        $this->deleteLogoFile($logoPath);
        foreach (array_filter($agreementPaths) as $path) {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        alert()->success('Berhasil!', 'Data Mitra berhasil dihapus.');

        return redirect()->route('partner.index');
    }

    private function storeLogoToPublic($file): string
    {
        $dir = public_path('uploads/mitra');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $filename = Str::random(32) . '.' . strtolower($file->getClientOriginalExtension() ?: 'png');
        $file->move($dir, $filename);

        return 'uploads/mitra/' . $filename;
    }

    private function deleteLogoFile(?string $path): void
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
