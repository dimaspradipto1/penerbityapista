<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Testimonial::truncate();

        $testimonials = [
            [
                'nama' => 'Dr. Rina Marlina, M.Kes.',
                'pekerjaan' => 'Dosen Kesehatan Masyarakat — Pembeli Buku Ajar K3',
                'kategori' => 'Pembeli Buku Cetak',
                'bintang' => 5,
                'pesan' => 'Kualitas cetakan buku sangat rapi, kertas nyaman dibaca, dan materinya sangat relevan untuk bahan ajar mahasiswa di kelas. Pengemasan aman dan pengiriman ke luar Batam juga cepat.',
                'aktif' => true,
            ],
            [
                'nama' => 'Ahmad Fauzi, M.Kom.',
                'pekerjaan' => 'Praktisi IT & Pembeli Buku Referensi',
                'kategori' => 'Pembeli Buku Cetak',
                'bintang' => 5,
                'pesan' => 'Pemesanan lewat website dan konfirmasi via WhatsApp admin sangat responsif. Buku referensi Transformasi Digital yang saya beli dikemas dengan bubble wrap tebal dan datang tepat waktu.',
                'aktif' => true,
            ],
            [
                'nama' => 'Siti Rahmawati, S.E.',
                'pekerjaan' => 'Mahasiswa Pascasarjana — Pembeli E-Book',
                'kategori' => 'Pembeli E-Book',
                'bintang' => 5,
                'pesan' => 'Sangat terbantu dengan pilihan versi E-Book PDF. Setelah konfirmasi pembayaran via WA, akses unduhan langsung aktif sehingga bisa segera dibaca sebagai referensi tesis.',
                'aktif' => true,
            ],
            [
                'nama' => 'Hendra Saputra, S.Sos.',
                'pekerjaan' => 'Kepala Unit Perpustakaan Perguruan Tinggi',
                'kategori' => 'Perpustakaan / Institusi',
                'bintang' => 5,
                'pesan' => 'Kami memesan puluhan eksemplar buku ajar dan monograf ber-ISBN untuk koleksi perpustakaan. Proses invoice resmi sangat rapi untuk keperluan administrasi kampus dan seluruh buku diterima dalam kondisi sempurna.',
                'aktif' => true,
            ],
            [
                'nama' => 'Muhammad Fajar',
                'pekerjaan' => 'Mahasiswa Teknik Industri Batam',
                'kategori' => 'Pembeli Buku Cetak',
                'bintang' => 5,
                'pesan' => 'Enak sekali ada pilihan ambil langsung di kantor penerbit tanpa ongkir. Harga bukunya terjangkau untuk mahasiswa dan isi buku metodologi penelitiannya sangat mudah dipahami.',
                'aktif' => true,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::create($t);
        }
    }
}
