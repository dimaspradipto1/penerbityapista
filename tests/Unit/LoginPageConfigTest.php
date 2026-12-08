<?php

namespace Tests\Unit;

use App\Support\LoginPageConfig;
use App\Support\TampilanConfig;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LoginPageConfigTest extends TestCase
{
    public function test_login_settings_use_defaults_and_persist_custom_values(): void
    {
        Storage::fake('public');

        $this->assertSame('Masuk ke Akun Anda', LoginPageConfig::get()->form_title);

        LoginPageConfig::save(array_merge(LoginPageConfig::defaults(), [
            'form_title' => 'Masuk ke Portal',
            'primary_color' => '#174b2b',
            'alumni_visible' => false,
        ]));

        $saved = LoginPageConfig::get();
        $this->assertSame('Masuk ke Portal', $saved->form_title);
        $this->assertSame('#174b2b', $saved->primary_color);
        $this->assertFalse($saved->alumni_visible);
    }

    public function test_legacy_navbar_settings_keep_new_default_menu_entries(): void
    {
        Storage::fake('public');
        TampilanConfig::reset('header');
        Storage::disk('public')->put('settings/tampilan.json', json_encode([
            'header' => ['judul' => 'Nama Lama', 'nav_labels' => ['beranda' => 'Home']],
        ]));

        $header = TampilanConfig::all()['header'];

        $this->assertSame('Home', $header['nav_labels']['beranda']);
        $this->assertSame('Profil', $header['nav_labels']['profil']);
        $this->assertTrue($header['nav_visible']['kontak']);
    }
}
