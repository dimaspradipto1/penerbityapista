<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class ThemeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        // Frontend Brand & Header
        'primary_color',
        'primary_dark_color',
        'secondary_color',
        'secondary_dark_color',
        'header_bg_color',
        'header_text_color',
        'header_active_bg_color',
        'header_active_text_color',
        'header_pmb_bg_color',
        'header_pmb_text_color',
        'header_login_bg_color',
        'header_login_text_color',
        'header_lang_bg_color',
        'header_lang_text_color',
        'header_border_color',
        'header_height',
        'header_is_sticky',
        'hero_bg_color',
        'hero_border_color',

        // Frontend Footer
        'footer_bg_color',
        'footer_text_color',
        'footer_heading_color',
        'footer_border_top_color',
        'footer_link_color',
        'footer_link_hover_color',
        'footer_social_bg_color',
        'footer_social_text_color',

        // Admin / Dashboard
        'admin_primary_color',
        'admin_accent_color',
        'admin_header_bg_color',
        'admin_header_text_color',
        'admin_header_brand_color',
        'admin_header_border_color',
        'admin_header_height',
        'admin_sidebar_bg_color',
        'admin_sidebar_text_color',
        'admin_sidebar_active_bg_color',
        'admin_sidebar_active_text_color',
        'admin_sidebar_hover_bg_color',
        'admin_sidebar_hover_text_color',
        'sections_order',
    ];

    protected $casts = [
        'header_is_sticky' => 'boolean',
        'sections_order' => 'array',
    ];

    public static function sectionCatalog(): array
    {
        return [
            'hero-banner'          => ['label' => 'Banner Hero (Slider)', 'icon' => 'bi-images'],
            'layanan-terkait'      => ['label' => 'Buku Terbaru (Carousel)', 'icon' => 'bi-book-half'],
            'katalog-buku-beranda' => ['label' => 'Katalog Buku Unggulan', 'icon' => 'bi-shop'],
            'profil-singkat'       => ['label' => 'Profil Penerbit & Video', 'icon' => 'bi-building'],
            'keunggulan'           => ['label' => 'Mengapa Memilih Penerbit Yapista', 'icon' => 'bi-patch-check'],
            'tanda-anggota-ikapi'  => ['label' => 'Tanda Anggota IKAPI', 'icon' => 'bi-award'],
            'organisasi-mahasiswa' => ['label' => 'Organisasi & Komunitas', 'icon' => 'bi-people'],
            'media-sosial'         => ['label' => 'Media Sosial', 'icon' => 'bi-instagram'],
            'alur-penerbitan'      => ['label' => 'Alur Penerbitan', 'icon' => 'bi-diagram-2'],
            'paket-penerbitan'     => ['label' => 'Paket Penerbitan', 'icon' => 'bi-stars'],
            'berita'               => ['label' => 'Berita, Pengumuman & Agenda', 'icon' => 'bi-newspaper'],
            'mitra'                => ['label' => 'Mitra', 'icon' => 'bi-diagram-3'],
            'alumni'               => ['label' => 'Review Pembeli', 'icon' => 'bi-chat-square-quote'],
            'faq'                  => ['label' => 'Tanya Jawab (FAQ)', 'icon' => 'bi-question-circle'],
        ];
    }

    public static function defaultSections(): array
    {
        $sections = [];
        $i = 1;
        foreach (array_keys(self::sectionCatalog()) as $key) {
            $sections[$key] = [
                'order' => $i++,
                'visible' => true,
            ];
        }
        return $sections;
    }

    public function getLayoutSections(): array
    {
        $catalog = self::sectionCatalog();
        $defaults = self::defaultSections();
        $saved = is_array($this->sections_order) ? $this->sections_order : [];

        // Jika data tersimpan masih format lama (belum memuat section baru seperti paket-penerbitan),
        // gunakan urutan standar terbaru sambil tetap mempertahankan status visible yang pernah diatur.
        $isLegacyOrder = ! isset($saved['paket-penerbitan']) || ! isset($saved['katalog-buku-beranda']);

        foreach ($saved as $key => $row) {
            if (isset($defaults[$key])) {
                $defaults[$key] = [
                    'order' => $isLegacyOrder ? $defaults[$key]['order'] : (int) ($row['order'] ?? $defaults[$key]['order']),
                    'visible' => (bool) ($row['visible'] ?? true),
                ];
            }
        }

        uasort($defaults, fn ($a, $b) => $a['order'] <=> $b['order']);

        $i = 1;
        foreach ($defaults as $k => &$item) {
            $item['order'] = $i++;
            $item['label'] = $catalog[$k]['label'] ?? $k;
            $item['icon'] = $catalog[$k]['icon'] ?? 'bi-square';
        }
        unset($item);

        return $defaults;
    }

    public static function defaultAttributes(): array
    {
        return [
            'primary_color'                  => '#046B26',
            'primary_dark_color'             => '#03521d',
            'secondary_color'                => '#FED802',
            'secondary_dark_color'           => '#e5c302',
            'header_bg_color'                => '#046B26',
            'header_text_color'              => '#ffffff',
            'header_active_bg_color'         => '#FED802',
            'header_active_text_color'       => '#046B26',
            'header_pmb_bg_color'            => '#FED802',
            'header_pmb_text_color'          => '#046B26',
            'header_login_bg_color'          => '#ffffff',
            'header_login_text_color'        => '#046B26',
            'header_lang_bg_color'           => '#03521d',
            'header_lang_text_color'         => '#ffffff',
            'header_border_color'            => '#FED802',
            'header_height'                  => 90,
            'header_is_sticky'               => true,
            'hero_bg_color'                  => '#046B26',
            'hero_border_color'              => '#FED802',

            'footer_bg_color'                => '#03521d',
            'footer_text_color'              => '#ffffff',
            'footer_heading_color'           => '#FED802',
            'footer_border_top_color'        => '#FED802',
            'footer_link_color'              => '#ffffff',
            'footer_link_hover_color'        => '#FED802',
            'footer_social_bg_color'         => '#FED802',
            'footer_social_text_color'       => '#046B26',

            'admin_primary_color'            => '#046B26',
            'admin_accent_color'             => '#FED802',
            'admin_header_bg_color'          => '#046B26',
            'admin_header_text_color'        => '#ffffff',
            'admin_header_brand_color'       => '#FED802',
            'admin_header_border_color'      => '#FED802',
            'admin_header_height'            => 78,
            'admin_sidebar_bg_color'         => '#ffffff',
            'admin_sidebar_text_color'       => '#046B26',
            'admin_sidebar_active_bg_color'  => '#eaf6ee',
            'admin_sidebar_active_text_color'=> '#046B26',
            'admin_sidebar_hover_bg_color'   => '#f8fcf9',
            'admin_sidebar_hover_text_color' => '#FED802',
            'sections_order'                 => self::defaultSections(),
        ];
    }

    public static function current(): self
    {
        try {
            if (!Schema::hasTable('theme_settings')) {
                return new self(self::defaultAttributes());
            }

            $setting = self::first();
            if (!$setting) {
                $setting = self::create(self::defaultAttributes());
            }

            return $setting;
        } catch (\Throwable $e) {
            return new self(self::defaultAttributes());
        }
    }
}
