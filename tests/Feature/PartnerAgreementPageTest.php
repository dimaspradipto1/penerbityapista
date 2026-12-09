<?php

namespace Tests\Feature;

use App\Models\Partner;
use App\Models\PartnerAgreement;
use Tests\TestCase;

class PartnerAgreementPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        \DB::purge('sqlite');
        $this->artisan('migrate', ['--database' => 'sqlite']);
    }

    public function test_kerjasama_page_shows_published_agreements_by_partner_category(): void
    {
        $partner = Partner::create([
            'nama' => 'Mitra Penerbitan Uji',
            'kategori' => 'mitra',
            'aktif' => true,
        ]);
        $platform = Partner::create([
            'nama' => 'Platform Distribusi Uji',
            'kategori' => 'platform',
            'aktif' => true,
        ]);

        foreach (['MOU', 'MOA', 'IA'] as $type) {
            PartnerAgreement::create([
                'partner_id' => $partner->id,
                'jenis' => $type,
                'judul' => "Dokumen {$type} Uji",
                'aktif' => true,
            ]);
        }

        PartnerAgreement::create([
            'partner_id' => $partner->id,
            'jenis' => 'MOU',
            'judul' => 'Dokumen Draft Uji',
            'aktif' => false,
        ]);
        PartnerAgreement::create([
            'partner_id' => $platform->id,
            'jenis' => 'MOU',
            'judul' => 'Kolaborasi Distribusi Uji',
            'aktif' => true,
        ]);

        $this->get(route('homepage.kerjasama'))
            ->assertOk()
            ->assertSee('Mitra Penerbitan Uji')
            ->assertSee('Platform Distribusi Uji')
            ->assertSee('Mitra Kerja Sama')
            ->assertSee('Layanan & Platform')
            ->assertSee('Dokumen MOU Uji')
            ->assertSee('Dokumen MOA Uji')
            ->assertSee('Dokumen IA Uji')
            ->assertSee('Kolaborasi Distribusi Uji')
            ->assertDontSee('Dokumen Draft Uji');
    }
}
