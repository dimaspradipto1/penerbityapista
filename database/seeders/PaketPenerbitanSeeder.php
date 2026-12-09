<?php

namespace Database\Seeders;

use App\Models\PaketPenerbitan;
use Illuminate\Database\Seeder;

class PaketPenerbitanSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PaketPenerbitan::defaultPackages() as $pkg) {
            PaketPenerbitan::updateOrCreate(
                ['nama_paket' => $pkg['nama_paket']],
                $pkg
            );
        }
    }
}
