<?php

namespace App\Http\Controllers;

use App\DataTables\PmbBrosurDataTable;
use App\Models\InformasiPmbHumas;
use App\Models\PmbBrosur;
use App\Models\PmbSetting;
use App\Models\ProgramStudi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminPmbController extends Controller
{
    /**
     * Dapatkan atau buat model PMB default.
     */
    private function getPmbData(): InformasiPmbHumas
    {
        return InformasiPmbHumas::firstOrCreate(
            ['id' => 1],
            [
                'judul' => 'Informasi Khusus Penerimaan Mahasiswa Baru',
                'subjudul' => 'Tahun Akademik 2026/2027 — Penerbit Yapista Ibnu Sina',
                'badge_text' => 'PMB TA 2026/2027',
                'deskripsi_singkat' => 'Biro Hubungan Masyarakat dan Protokoler Penerbit Yapista Ibnu Sina menyajikan informasi resmi dan panduan lengkap Penerimaan Mahasiswa Baru (PMB) untuk jenjang Sarjana (S1) dan Pascasarjana (S2). Unduh buku panduan dan simak brosur infografis pendaftaran di bawah ini.',
                'link_pendaftaran' => 'https://pmb.uis.ac.id',
                'no_wa_pmb' => '082283958644',
                'gelombang_info' => "• Gelombang I : Januari - Maret 2026\n• Gelombang II : April - Juni 2026\n• Gelombang III: Juli - September 2026",
                'persyaratan_info' => "1. Salinan Ijazah/SKL SMA/SMK/MA/Sederajat yang dilegalisir (2 lembar)\n2. Salinan Kartu Keluarga (KK) dan KTP (2 lembar)\n3. Pas foto berwarna ukuran 3x4 (3 lembar)\n4. Mengisi formulir pendaftaran daring di portal resmi PMB Penerbit Yapista Ibnu Sina",
                'is_active' => true,
            ]
        );
    }

    /**
     * 1. Halaman Informasi PMB (Identitas & Pengumuman)
     */
    public function index(): View
    {
        $pmb = $this->getPmbData();
        return view('pages.pmb.informasi', compact('pmb'));
    }

    public function updateInformasi(Request $request): RedirectResponse
    {
        $pmb = $this->getPmbData();

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'subjudul' => 'nullable|string|max:255',
            'badge_text' => 'nullable|string|max:100',
            'deskripsi_singkat' => 'nullable|string',
            'link_pendaftaran' => 'nullable|string|max:255',
            'no_wa_pmb' => 'nullable|string|max:50',
            'gelombang_info' => 'nullable|string',
            'persyaratan_info' => 'nullable|string',
            'beasiswa_info' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $pmb->update([
            'judul' => $validated['judul'],
            'subjudul' => $validated['subjudul'] ?? null,
            'badge_text' => $validated['badge_text'] ?? null,
            'deskripsi_singkat' => $validated['deskripsi_singkat'] ?? null,
            'link_pendaftaran' => $validated['link_pendaftaran'] ?? ($pmb->link_pendaftaran ?: 'https://pmb.uis.ac.id'),
            'no_wa_pmb' => $validated['no_wa_pmb'] ?? null,
            'gelombang_info' => $validated['gelombang_info'] ?? $pmb->gelombang_info,
            'persyaratan_info' => $validated['persyaratan_info'] ?? $pmb->persyaratan_info,
            'beasiswa_info' => $validated['beasiswa_info'] ?? null,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->back()->with('success', 'Informasi PMB (Jadwal Gelombang & Syarat Berkas) berhasil diperbarui!');
    }

    /**
     * 2. Halaman Jadwal Gelombang
     */
    public function gelombang(): View
    {
        $pmb = $this->getPmbData();
        return view('pages.pmb.gelombang', compact('pmb'));
    }

    public function updateGelombang(Request $request): RedirectResponse
    {
        $pmb = $this->getPmbData();

        $validated = $request->validate([
            'gelombang_info' => 'required|string',
        ]);

        $pmb->update([
            'gelombang_info' => $validated['gelombang_info'],
        ]);

        return redirect()->back()->with('success', 'Jadwal Gelombang PMB berhasil diperbarui!');
    }

    /**
     * 3. Halaman Syarat Pendaftaran
     */
    public function syarat(): View
    {
        $pmb = $this->getPmbData();
        return view('pages.pmb.syarat', compact('pmb'));
    }

    public function updateSyarat(Request $request): RedirectResponse
    {
        $pmb = $this->getPmbData();

        $validated = $request->validate([
            'persyaratan_info' => 'required|string',
        ]);

        $pmb->update([
            'persyaratan_info' => $validated['persyaratan_info'],
        ]);

        return redirect()->back()->with('success', 'Persyaratan Pendaftaran PMB berhasil diperbarui!');
    }

    /**
     * 5. Halaman Kelola Galeri Brosur & Poster PMB (DataTable Antar-Fakultas)
     */
    public function brosur(PmbBrosurDataTable $dataTable)
    {
        PmbBrosur::ensureTableExists();

        $pmb = $this->getPmbData();

        // Opsi Fakultas dari ProgramStudi + Universitas
        $fakultasFromProdi = ProgramStudi::select('fakultas')
            ->distinct()
            ->pluck('fakultas')
            ->filter()
            ->values()
            ->toArray();

        $defaultFakultas = [
            'Universitas',
            'Fakultas Sains dan Teknologi',
            'Fakultas Ekonomi dan Bisnis',
            'Fakultas Ilmu Kesehatan',
            'Program Pascasarjana',
        ];

        $fakultasOptions = array_values(array_unique(array_merge($defaultFakultas, $fakultasFromProdi)));

        return $dataTable->render('pages.pmb.brosur', compact('pmb', 'fakultasOptions'));
    }

    /**
     * Simpan Brosur Baru
     */
    public function storeBrosur(Request $request): RedirectResponse
    {
        PmbBrosur::ensureTableExists();

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_fakultas' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'file_pdf' => 'nullable|mimes:pdf|max:20480',
            'deskripsi' => 'nullable|string',
            'tahun_akademik' => 'nullable|string|max:50',
            'urutan' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        // Simpan gambar dengan nama original yang aman
        $fileGambar = $request->file('gambar');
        $originalGambarName = $fileGambar->getClientOriginalName();
        $cleanGambarName = pathinfo($originalGambarName, PATHINFO_FILENAME);
        $extGambar = $fileGambar->getClientOriginalExtension() ?: 'png';
        $safeGambarTarget = \Illuminate\Support\Str::slug($cleanGambarName) . '.' . $extGambar;
        if (Storage::disk('public')->exists('pmb-brosur/' . $safeGambarTarget)) {
            $safeGambarTarget = \Illuminate\Support\Str::slug($cleanGambarName) . '_' . date('Ymd_His') . '.' . $extGambar;
        }
        $gambarPath = $fileGambar->storeAs('pmb-brosur', $safeGambarTarget, 'public');

        $pdfPath = null;
        $originalPdfName = null;
        if ($request->hasFile('file_pdf')) {
            $filePdf = $request->file('file_pdf');
            $originalPdfName = $filePdf->getClientOriginalName();
            $cleanPdfName = pathinfo($originalPdfName, PATHINFO_FILENAME);
            $extPdf = $filePdf->getClientOriginalExtension() ?: 'pdf';
            $safePdfTarget = \Illuminate\Support\Str::slug($cleanPdfName) . '.' . $extPdf;
            if (Storage::disk('public')->exists('pmb-brosur-pdf/' . $safePdfTarget)) {
                $safePdfTarget = \Illuminate\Support\Str::slug($cleanPdfName) . '_' . date('Ymd_His') . '.' . $extPdf;
            }
            $pdfPath = $filePdf->storeAs('pmb-brosur-pdf', $safePdfTarget, 'public');
        }

        PmbBrosur::create([
            'judul' => $validated['judul'],
            'kategori_fakultas' => $validated['kategori_fakultas'],
            'gambar' => $gambarPath,
            'nama_file_asli' => $originalGambarName,
            'file_pdf' => $pdfPath,
            'nama_pdf_asli' => $originalPdfName,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'tahun_akademik' => $validated['tahun_akademik'] ?? '2026/2027',
            'urutan' => $validated['urutan'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.pmb.brosur')->with('success', 'Brosur & Poster PMB baru berhasil ditambahkan!');
    }

    /**
     * Update Brosur Item
     */
    public function updateBrosurItem(Request $request, $id): RedirectResponse
    {
        PmbBrosur::ensureTableExists();

        $brosur = PmbBrosur::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_fakultas' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'file_pdf' => 'nullable|mimes:pdf|max:20480',
            'deskripsi' => 'nullable|string',
            'tahun_akademik' => 'nullable|string|max:50',
            'urutan' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        // Gambar Baru
        if ($request->hasFile('gambar')) {
            if ($brosur->gambar && Storage::disk('public')->exists($brosur->gambar)) {
                Storage::disk('public')->delete($brosur->gambar);
            }
            $fileGambar = $request->file('gambar');
            $originalGambarName = $fileGambar->getClientOriginalName();
            $cleanGambarName = pathinfo($originalGambarName, PATHINFO_FILENAME);
            $extGambar = $fileGambar->getClientOriginalExtension() ?: 'png';
            $safeGambarTarget = \Illuminate\Support\Str::slug($cleanGambarName) . '.' . $extGambar;
            if (Storage::disk('public')->exists('pmb-brosur/' . $safeGambarTarget)) {
                $safeGambarTarget = \Illuminate\Support\Str::slug($cleanGambarName) . '_' . date('Ymd_His') . '.' . $extGambar;
            }
            $brosur->gambar = $fileGambar->storeAs('pmb-brosur', $safeGambarTarget, 'public');
            $brosur->nama_file_asli = $originalGambarName;
        }

        // PDF Baru
        if ($request->hasFile('file_pdf')) {
            if ($brosur->file_pdf && Storage::disk('public')->exists($brosur->file_pdf)) {
                Storage::disk('public')->delete($brosur->file_pdf);
            }
            $filePdf = $request->file('file_pdf');
            $originalPdfName = $filePdf->getClientOriginalName();
            $cleanPdfName = pathinfo($originalPdfName, PATHINFO_FILENAME);
            $extPdf = $filePdf->getClientOriginalExtension() ?: 'pdf';
            $safePdfTarget = \Illuminate\Support\Str::slug($cleanPdfName) . '.' . $extPdf;
            if (Storage::disk('public')->exists('pmb-brosur-pdf/' . $safePdfTarget)) {
                $safePdfTarget = \Illuminate\Support\Str::slug($cleanPdfName) . '_' . date('Ymd_His') . '.' . $extPdf;
            }
            $brosur->file_pdf = $filePdf->storeAs('pmb-brosur-pdf', $safePdfTarget, 'public');
            $brosur->nama_pdf_asli = $originalPdfName;
        } elseif ($request->boolean('hapus_pdf') && $brosur->file_pdf) {
            if (Storage::disk('public')->exists($brosur->file_pdf)) {
                Storage::disk('public')->delete($brosur->file_pdf);
            }
            $brosur->file_pdf = null;
            $brosur->nama_pdf_asli = null;
        }

        $brosur->judul = $validated['judul'];
        $brosur->kategori_fakultas = $validated['kategori_fakultas'];
        $brosur->deskripsi = $validated['deskripsi'] ?? null;
        $brosur->tahun_akademik = $validated['tahun_akademik'] ?? '2026/2027';
        $brosur->urutan = $validated['urutan'] ?? 0;
        $brosur->is_active = $request->boolean('is_active');
        $brosur->save();

        return redirect()->route('admin.pmb.brosur')->with('success', 'Brosur & Poster PMB berhasil diperbarui!');
    }

    /**
     * Hapus Brosur Item
     */
    public function destroyBrosur($id): RedirectResponse
    {
        PmbBrosur::ensureTableExists();

        $brosur = PmbBrosur::findOrFail($id);

        if ($brosur->gambar && Storage::disk('public')->exists($brosur->gambar)) {
            Storage::disk('public')->delete($brosur->gambar);
        }
        if ($brosur->file_pdf && Storage::disk('public')->exists($brosur->file_pdf)) {
            Storage::disk('public')->delete($brosur->file_pdf);
        }

        $brosur->delete();

        return redirect()->route('admin.pmb.brosur')->with('success', 'Brosur / Poster PMB berhasil dihapus!');
    }

    /**
     * 6. Halaman Dokumen Panduan PMB (PDF / Link Google Drive)
     */
    public function dokumen(): View
    {
        $pmb = $this->getPmbData();
        return view('pages.pmb.dokumen', compact('pmb'));
    }

    public function updateDokumen(Request $request): RedirectResponse
    {
        $pmb = $this->getPmbData();

        $request->validate([
            'file_pdf_nama' => 'nullable|string|max:255',
            'link_gdrive' => 'nullable|url|max:1000',
            'file_pdf' => 'nullable|file|mimes:pdf|max:51200',
        ], [
            'link_gdrive.url' => 'Format tautan Google Drive harus valid (https://...).',
            'file_pdf.mimes' => 'Format file dokumen harus PDF.',
            'file_pdf.max' => 'Ukuran file PDF maksimal 50 MB.',
        ]);

        $pmb->file_pdf_nama = $request->input('file_pdf_nama') ?: ($pmb->file_pdf_nama ?: 'Buku Panduan PMB.pdf');

        // Jika mengisi link Google Drive
        if ($request->filled('link_gdrive')) {
            $pmb->file_pdf = $request->input('link_gdrive');
        } elseif ($request->hasFile('file_pdf')) {
            if ($pmb->file_pdf && !str_starts_with($pmb->file_pdf, 'http') && Storage::disk('public')->exists($pmb->file_pdf)) {
                Storage::disk('public')->delete($pmb->file_pdf);
            }
            $file = $request->file('file_pdf');
            $pmb->file_pdf = $file->store('informasi-pmb', 'public');
            if (!$request->filled('file_pdf_nama')) {
                $pmb->file_pdf_nama = $file->getClientOriginalName();
            }
        } elseif ($request->boolean('hapus_pdf')) {
            if ($pmb->file_pdf && !str_starts_with($pmb->file_pdf, 'http') && Storage::disk('public')->exists($pmb->file_pdf)) {
                Storage::disk('public')->delete($pmb->file_pdf);
            }
            $pmb->file_pdf = null;
            $pmb->file_pdf_nama = null;
        }

        $pmb->save();

        return redirect()->back()->with('success', 'Dokumen Panduan PMB berhasil diperbarui!');
    }

    /**
     * 7. Halaman Daftar Online (Submit Link PMB Online)
     */
    public function linkDaftar(): View
    {
        $pmb = $this->getPmbData();
        $pmbSetting = PmbSetting::first();
        return view('pages.pmb.link-daftar', compact('pmb', 'pmbSetting'));
    }

    public function updateLinkDaftar(Request $request): RedirectResponse
    {
        $pmb = $this->getPmbData();

        $validated = $request->validate([
            'link_pendaftaran' => 'required|url|max:1000',
        ], [
            'link_pendaftaran.required' => 'Tautan pendaftaran PMB online wajib diisi.',
            'link_pendaftaran.url' => 'Tautan harus diawali dengan http:// atau https:// (format URL valid).',
        ]);

        $link = trim($validated['link_pendaftaran']);

        // Update di InformasiPmbHumas
        $pmb->update([
            'link_pendaftaran' => $link,
        ]);

        // Sinkronisasi juga ke PmbSetting untuk tombol beranda jika ada
        $pmbSetting = PmbSetting::first();
        if ($pmbSetting) {
            $pmbSetting->update([
                'tombol_link_1' => $link,
            ]);
        }

        return redirect()->back()->with('success', 'Tautan Portal Pendaftaran PMB Online berhasil diperbarui dan disinkronkan ke seluruh sistem!');
    }
}
