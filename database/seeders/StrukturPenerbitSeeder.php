<?php

namespace Database\Seeders;

use App\Models\PimpinanManajemen;
use App\Models\ProfilPimpinan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StrukturPenerbitSeeder extends Seeder
{
    public function run(): void
    {
        ProfilPimpinan::query()->delete();
        PimpinanManajemen::query()->delete();

        $members = [
            // BARIS 1: PELINDUNG, PENGARAH, PENANGGUNG JAWAB & DIREKTUR/KEPALA PENERBIT
            [
                'nama' => 'drg. Andi Tenri Ummu, M.M',
                'jabatan' => 'Pelindung / Penasihat',
                'baris' => 1,
                'urutan' => 1,
                'biografi' => '<p><strong>drg. Andi Tenri Ummu, M.M</strong> menjabat sebagai <strong>Pelindung / Penasihat</strong> Penerbit Yayasan Pendidikan Ibnu Sina (YAPISTA) Batam. Beliau memberikan arahan strategis, pengawasan tata kelola yayasan, serta dukungan penuh terhadap pengembangan ekosistem literasi dan penerbitan buku akademik yang kolaboratif, profesional, amanah, dan berkelanjutan.</p>',
            ],
            [
                'nama' => 'Assoc Prof. Dr. Ir. Larisang, M.T., IPU., ASEAN ENG',
                'jabatan' => 'Pengarah Umum',
                'baris' => 1,
                'urutan' => 2,
                'biografi' => '<p><strong>Assoc Prof. Dr. Ir. Larisang, M.T., IPU., ASEAN ENG</strong> menjabat sebagai <strong>Pengarah Umum</strong> Penerbit Yayasan Pendidikan Ibnu Sina Batam. Beliau mengarahkan kebijakan mutu publikasi ilmiah, sinergi penerbitan buku ajar dan buku referensi perguruan tinggi, serta penguatan reputasi akademik nasional dan internasional.</p>',
            ],
            [
                'nama' => 'Dr. Ice Irawati, S.K.M., M.Kes',
                'jabatan' => 'Penanggung Jawab',
                'baris' => 1,
                'urutan' => 3,
                'biografi' => '<p><strong>Dr. Ice Irawati, S.K.M., M.Kes</strong> menjabat sebagai <strong>Penanggung Jawab</strong> Penerbit Yayasan Pendidikan Ibnu Sina Batam. Beliau bertanggung jawab atas penyelenggaraan standar penerbitan, penjaminan mutu naskah akademik, serta kepatuhan legalitas anggota IKAPI Kepulauan Riau.</p>',
            ],
            [
                'nama' => 'Nanda Jarti, S.Kom., M.Kom',
                'jabatan' => 'Direktur / Kepala Penerbit',
                'baris' => 1,
                'urutan' => 4,
                'biografi' => '<p><strong>Nanda Jarti, S.Kom., M.Kom</strong> menjabat sebagai <strong>Direktur / Kepala Penerbit</strong> Penerbit Yayasan Pendidikan Ibnu Sina Batam. Beliau memimpin operasional penerbitan secara menyeluruh, koordinasi lintas divisi (redaksi, produksi, pemasaran, administrasi, dan website), serta layanan kemitraan penulis dan pengurusan ISBN/HKI.</p>',
            ],

            // BARIS 2: REDAKSI / EDITORIAL, SEKRETARIS & REVIEWER
            [
                'nama' => 'Dr. Andika Prasetya Nugraha, S.E., M.M',
                'jabatan' => 'Divisi Redaksi / Editorial',
                'baris' => 2,
                'urutan' => 1,
                'biografi' => '<p><strong>Dr. Andika Prasetya Nugraha, S.E., M.M</strong> memimpin <strong>Divisi Redaksi / Editorial</strong> Penerbit Yapista Ibnu Sina Batam. Bertanggung jawab atas seleksi naskah masuk, penyuntingan substansi dan bahasa sesuai kaidah EYD, serta penjaminan standar kualitas isi buku terbitan.</p>',
            ],
            [
                'nama' => 'Ir. Khoerun Nisa Safitri, S.T., M.T',
                'jabatan' => 'Sekretaris',
                'baris' => 2,
                'urutan' => 2,
                'biografi' => '<p><strong>Ir. Khoerun Nisa Safitri, S.T., M.T</strong> menjabat sebagai <strong>Sekretaris</strong> Penerbit Yapista Ibnu Sina Batam. Mengelola kesekretariatan penerbit, korespondensi resmi penulis dan instansi, pengarsipan dokumen MoU/ISBN/IKAPI, serta koordinasi jadwal terbit.</p>',
            ],
            [
                'nama' => 'Dr. Yandra Rivaldo, S.E., M.M',
                'jabatan' => 'Divisi Redaksi / Reviewer',
                'baris' => 2,
                'urutan' => 3,
                'biografi' => '<p><strong>Dr. Yandra Rivaldo, S.E., M.M</strong> bertugas pada <strong>Divisi Redaksi / Reviewer</strong> Penerbit Yapista Ibnu Sina Batam. Melaksanakan telaah sejawat (peer-review), evaluasi kelayakan ilmiah, cek orisinalitas naskah, serta rekomendasi penyempurnaan buku ajar, monograf, dan buku referensi.</p>',
            ],

            // BARIS 3: PRODUKSI, PEMASARAN, ADMINISTRASI & DESAIN WEBSITE
            [
                'nama' => 'Nofri Yudi Arifin, S.Kom., M.Kom',
                'jabatan' => 'Divisi Produksi & Percetakan',
                'baris' => 3,
                'urutan' => 1,
                'biografi' => '<p><strong>Nofri Yudi Arifin, S.Kom., M.Kom</strong> mengelola <strong>Divisi Produksi &amp; Percetakan</strong> Penerbit Yapista Ibnu Sina Batam. Bertanggung jawab atas tata letak (layout), desain sampul, pra-cetak, quality control hasil cetak, hingga produksi buku cetak dan format e-book.</p>',
            ],
            [
                'nama' => 'Ir. Ery Sugito, S.T., M.T., Ph.D',
                'jabatan' => 'Divisi Pemasaran & Distribusi',
                'baris' => 3,
                'urutan' => 2,
                'biografi' => '<p><strong>Ir. Ery Sugito, S.T., M.T., Ph.D</strong> memimpin <strong>Divisi Pemasaran &amp; Distribusi</strong> Penerbit Yapista Ibnu Sina Batam. Mengelola strategi promosi buku, distribusi ke perpustakaan, toko buku, marketplace, dan jaringan mitra perguruan tinggi.</p>',
            ],
            [
                'nama' => 'Marlinah Umar, S.Kom',
                'jabatan' => 'Administrasi',
                'baris' => 3,
                'urutan' => 3,
                'biografi' => '<p><strong>Marlinah Umar, S.Kom</strong> menangani bagian <strong>Administrasi</strong> Penerbit Yapista Ibnu Sina Batam, meliputi layanan pemesanan buku, pencatatan transaksi dan invoice, administrasi royalti, serta dukungan operasional harian penerbit.</p>',
            ],
            [
                'nama' => 'Dimas Pradipto, S.Kom., M.Kom',
                'jabatan' => 'Desain Website',
                'baris' => 3,
                'urutan' => 4,
                'biografi' => '<p><strong>Dimas Pradipto, S.Kom., M.Kom</strong> bertanggung jawab atas <strong>Desain Website</strong> dan sistem informasi digital Penerbit Yapista Ibnu Sina Batam, termasuk pengelolaan katalog buku online, fitur pemesanan, tampilan antarmuka, dan optimalisasi indeksasi digital.</p>',
            ],
        ];

        foreach ($members as $idx => $m) {
            ProfilPimpinan::create([
                'nama' => $m['nama'],
                'slug' => Str::slug($m['nama']),
                'jabatan' => $m['jabatan'],
                'baris' => $m['baris'],
                'foto' => null,
                'biografi' => $m['biografi'],
                'urutan' => $m['urutan'],
                'is_active' => true,
            ]);

            PimpinanManajemen::create([
                'kategori' => 'Rektorat',
                'no_urut' => $idx + 1,
                'nama' => $m['nama'],
                'jabatan' => $m['jabatan'],
                'is_active' => true,
            ]);
        }
    }
}
