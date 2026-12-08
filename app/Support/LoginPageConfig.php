<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class LoginPageConfig
{
    private const FILE_PATH = 'settings/login-page.json';

    public static function defaults(): array
    {
        return [
            'brand_title' => 'Penerbit Yapista Ibnu Sina',
            'brand_subtitle' => 'Portal Akademik & Administrasi Terpadu',
            'form_badge' => 'AUTENTIKASI AKUN',
            'form_title' => 'Masuk ke Akun Anda',
            'form_description' => 'Gunakan kredensial resmi untuk mengakses panel kontrol sistem.',
            'email_label' => 'Email Institusi / Akun',
            'email_placeholder' => 'nama@uis.ac.id',
            'password_label' => 'Kata Sandi',
            'password_placeholder' => 'Masukkan kata sandi Anda',
            'remember_label' => 'Ingat saya di perangkat ini',
            'submit_label' => 'Masuk ke Portal',
            'alumni_visible' => true,
            'alumni_title' => 'Alumni atau Mitra Penerbit Yapista Ibnu Sina?',
            'alumni_description' => 'Kirimkan ulasan & testimoni tanpa perlu login',
            'primary_color' => '#046B26',
            'accent_color' => '#FED802',
            'panel_color' => '#edf6f0',
            'logo' => null,
            'background_image' => null,
        ];
    }

    public static function get(): object
    {
        $settings = self::defaults();

        if (Storage::disk('public')->exists(self::FILE_PATH)) {
            $saved = json_decode((string) Storage::disk('public')->get(self::FILE_PATH), true);
            if (\is_array($saved)) {
                $settings = array_merge($settings, $saved);
            }
        }

        $settings['logo_url'] = ! empty($settings['logo']) && Storage::disk('public')->exists($settings['logo'])
            ? asset('storage/'.$settings['logo'])
            : asset('frontend/img/logoyapista.png');
        $settings['background_image_url'] = ! empty($settings['background_image']) && Storage::disk('public')->exists($settings['background_image'])
            ? asset('storage/'.$settings['background_image'])
            : asset('frontend/img/gedung-uis.jpg');

        return (object) $settings;
    }

    public static function save(array $settings): void
    {
        Storage::disk('public')->put(
            self::FILE_PATH,
            json_encode(array_merge(self::defaults(), $settings, ['updated_at' => now()->toIso8601String()]), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    public static function reset(): void
    {
        Storage::disk('public')->put(
            self::FILE_PATH,
            json_encode(self::defaults(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
