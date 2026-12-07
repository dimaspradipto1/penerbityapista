<?php

namespace Database\Seeders;

use App\Models\AlurPenerbitan;
use Illuminate\Database\Seeder;

class AlurPenerbitanSeeder extends Seeder
{
    public function run(): void
    {
        AlurPenerbitan::truncate();

        $steps = [
            [
                'urutan' => 1,
                'judul' => 'Penulisan Naskah',
                'deskripsi' => 'Penulis menyelesaikan naskah sesuai panduan dan template hingga siap diajukan.',
                'icon' => 'bi-pencil-square',
                'is_active' => true,
            ],
            [
                'urutan' => 2,
                'judul' => 'Pengajuan ke Penerbit',
                'deskripsi' => 'Naskah dikirimkan kepada tim Penerbit Yapista Ibnu Sina untuk proses evaluasi awal.',
                'icon' => 'bi-cloud-arrow-up',
                'is_active' => true,
            ],
            [
                'urutan' => 3,
                'judul' => 'Seleksi & Review Editorial',
                'deskripsi' => 'Pengecekan kualitas isi, orisinalitas, serta kelayakan naskah oleh tim editorial.',
                'icon' => 'bi-search',
                'is_active' => true,
            ],
            [
                'urutan' => 4,
                'judul' => 'Editing Naskah',
                'deskripsi' => 'Penyempurnaan struktur isi, tata bahasa (EYD), dan sitasi agar sesuai standar akademik.',
                'icon' => 'bi-pen',
                'is_active' => true,
            ],
            [
                'urutan' => 5,
                'judul' => 'Desain Sampul & Tata Letak',
                'deskripsi' => 'Pembuatan desain cover menarik dan layout isi buku profesional siap cetak.',
                'icon' => 'bi-palette',
                'is_active' => true,
            ],
            [
                'urutan' => 6,
                'judul' => 'Proofreading Akhir & ISBN',
                'deskripsi' => 'Pemeriksaan akhir bersama penulis serta pengurusan legalitas ISBN / e-ISBN Perpusnas.',
                'icon' => 'bi-patch-check',
                'is_active' => true,
            ],
            [
                'urutan' => 7,
                'judul' => 'Cetak & Produksi',
                'deskripsi' => 'Buku diproduksi dan dicetak dengan kualitas kertas serta penjilidan standar penerbit.',
                'icon' => 'bi-printer',
                'is_active' => true,
            ],
            [
                'urutan' => 8,
                'judul' => 'Distribusi & Pemasaran',
                'deskripsi' => 'Buku resmi terbit, masuk katalog toko online, dan siap sampai ke tangan pembaca.',
                'icon' => 'bi-truck',
                'is_active' => true,
            ],
        ];

        foreach ($steps as $step) {
            AlurPenerbitan::create($step);
        }
    }
}
