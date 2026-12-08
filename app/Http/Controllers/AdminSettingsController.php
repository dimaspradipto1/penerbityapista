<?php

namespace App\Http\Controllers;

use App\Support\LoginPageConfig;
use App\Support\TampilanConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminSettingsController extends Controller
{
    public function login(): View
    {
        return view('pages.login-setting.index', ['settings' => LoginPageConfig::get()]);
    }

    public function updateLogin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand_title' => ['required', 'string', 'max:100'],
            'brand_subtitle' => ['nullable', 'string', 'max:150'],
            'form_badge' => ['required', 'string', 'max:60'],
            'form_title' => ['required', 'string', 'max:100'],
            'form_description' => ['required', 'string', 'max:200'],
            'email_label' => ['required', 'string', 'max:60'],
            'email_placeholder' => ['required', 'string', 'max:100'],
            'password_label' => ['required', 'string', 'max:60'],
            'password_placeholder' => ['required', 'string', 'max:100'],
            'remember_label' => ['required', 'string', 'max:80'],
            'submit_label' => ['required', 'string', 'max:50'],
            'alumni_title' => ['required', 'string', 'max:120'],
            'alumni_description' => ['required', 'string', 'max:150'],
            'primary_color' => ['required', 'regex:/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/'],
            'accent_color' => ['required', 'regex:/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/'],
            'panel_color' => ['required', 'regex:/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/'],
            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:10240'],
            'background_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:15360'],
        ]);
        unset($validated['logo'], $validated['background_image']);

        $settings = get_object_vars(LoginPageConfig::get());
        unset($settings['logo_url'], $settings['background_image_url'], $settings['updated_at']);
        $settings = array_merge($settings, $validated, [
            'alumni_visible' => $request->boolean('alumni_visible'),
        ]);

        foreach (['logo', 'background_image'] as $imageField) {
            $removeField = 'remove_'.$imageField;
            if ($request->hasFile($imageField)) {
                if (! empty($settings[$imageField])) {
                    Storage::disk('public')->delete($settings[$imageField]);
                }
                $settings[$imageField] = $request->file($imageField)->store('settings/login', 'public');
            } elseif ($request->boolean($removeField)) {
                if (! empty($settings[$imageField])) {
                    Storage::disk('public')->delete($settings[$imageField]);
                }
                $settings[$imageField] = null;
            }
        }

        LoginPageConfig::save($settings);

        return redirect()->route('auth-settings.index')->with('success', 'Pengaturan halaman login berhasil disimpan.');
    }

    public function resetLogin(): RedirectResponse
    {
        $settings = LoginPageConfig::get();
        foreach ([$settings->logo, $settings->background_image] as $path) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }
        LoginPageConfig::reset();

        return redirect()->route('auth-settings.index')->with('success', 'Pengaturan halaman login dikembalikan ke standar.');
    }

    public function navbar(): View
    {
        return view('pages.navbar-setting.index', ['settings' => TampilanConfig::get()->header]);
    }

    public function updateNavbar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:80'],
            'subjudul' => ['nullable', 'string', 'max:120'],
            'admin_judul' => ['required', 'string', 'max:80'],
            'nav_labels' => ['required', 'array'],
            'nav_labels.*' => ['required', 'string', 'max:60'],
            'nav_visible' => ['nullable', 'array'],
            'nav_visible.*' => ['boolean'],
            'login_label' => ['required', 'string', 'max:40'],
            'pmb_label' => ['required', 'string', 'max:40'],
            'pmb_url' => ['required', 'string', 'max:255', function ($attribute, $value, $fail) {
                $isLocalPath = str_starts_with($value, '/') && ! str_starts_with($value, '//') && ! str_contains($value, '\\');
                $isWebUrl = filter_var($value, FILTER_VALIDATE_URL) && preg_match('/^https?:\\/\\//i', $value);
                if ($attribute === 'pmb_url' && ! $isLocalPath && ! $isWebUrl) {
                    $fail('Tautan PMB harus berupa URL lengkap atau path yang diawali garis miring.');
                }
            }],
            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:10240'],
            'admin_logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:10240'],
        ]);
        unset($validated['logo'], $validated['admin_logo']);

        $header = TampilanConfig::all()['header'];
        $header = array_merge($header, $validated, [
            'nav_visible' => array_fill_keys(array_keys(TampilanConfig::defaults()['header']['nav_visible']), false),
            'cart_visible' => $request->boolean('cart_visible'),
            'login_visible' => $request->boolean('login_visible'),
            'pmb_visible' => $request->boolean('pmb_visible'),
            'lang_visible' => $request->boolean('lang_visible'),
        ]);
        $header['nav_visible'] = array_merge(
            $header['nav_visible'],
            array_fill_keys(array_keys(TampilanConfig::defaults()['header']['nav_visible']), false),
            array_map(fn ($value) => filter_var($value, FILTER_VALIDATE_BOOLEAN), (array) $request->input('nav_visible', []))
        );

        foreach (['logo', 'admin_logo'] as $imageField) {
            $removeField = 'remove_'.$imageField;
            if ($request->hasFile($imageField)) {
                if (! empty($header[$imageField])) {
                    Storage::disk('public')->delete($header[$imageField]);
                }
                $header[$imageField] = $request->file($imageField)->store('settings/navbar', 'public');
            } elseif ($request->boolean($removeField)) {
                if (! empty($header[$imageField])) {
                    Storage::disk('public')->delete($header[$imageField]);
                }
                $header[$imageField] = null;
            }
        }

        TampilanConfig::save('header', $header);

        return redirect()->route('navbar-settings.index')->with('success', 'Pengaturan navbar berhasil disimpan.');
    }
}
