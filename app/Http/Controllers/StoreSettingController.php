<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\StoreSetting;
use App\Services\OrderNotificationService;
use App\Support\WaAdminConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StoreSettingController extends Controller
{
    public function index()
    {
        $setting = StoreSetting::current();

        return view('pages.store-setting.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = StoreSetting::current();

        $validated = $request->validate([
            'store_name' => 'required|string|max:150',
            'wa_admin' => 'nullable|string|max:30',
            'admin_email' => 'nullable|email|max:150',
            'wa_gateway_url' => 'nullable|url|max:255',
            'wa_gateway_token' => 'nullable|string|max:255',
            'bank_name' => 'required|string|max:120',
            'bank_account_number' => 'required|string|max:60',
            'bank_account_name' => 'required|string|max:150',
            'bank_2_name' => 'nullable|string|max:120',
            'bank_2_account_number' => 'nullable|string|max:60',
            'bank_2_account_name' => 'nullable|string|max:150',
            'qris_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'pickup_label' => 'required|string|max:180',
            'pickup_address' => 'required|string|max:255',
            'local_courier_name' => 'required|string|max:120',
            'local_courier_fee' => 'required|integer|min:0|max:1000000',
            'ppn_rate' => 'required|numeric|min:0|max:100',
            'payment_deadline_hours' => 'required|integer|min:1|max:168',
            'wholesale_min_qty' => 'required|integer|min:2|max:1000',
            'wholesale_note' => 'nullable|string|max:255',
        ]);

        if ($request->boolean('remove_qris') && $setting->qris_image) {
            $oldPath = public_path(ltrim($setting->qris_image, '/'));
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
            $validated['qris_image'] = null;
        } else {
            unset($validated['qris_image']);
        }

        if ($request->hasFile('qris_image')) {
            $dir = public_path('uploads/store');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            if ($setting->qris_image) {
                $oldPath = public_path(ltrim($setting->qris_image, '/'));
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $file = $request->file('qris_image');
            $filename = 'qris-' . time() . '-' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $validated['qris_image'] = 'uploads/store/' . $filename;
        }

        $validated['ppn_is_active'] = $request->boolean('ppn_is_active');
        $validated['notify_email_enabled'] = $request->boolean('notify_email_enabled');
        $validated['wa_gateway_enabled'] = $request->boolean('wa_gateway_enabled');
        $validated['notify_buyer_wa'] = $request->boolean('notify_buyer_wa');
        if (empty($validated['wa_gateway_url'])) {
            $validated['wa_gateway_url'] = 'https://api.fonnte.com/send';
        }

        $setting->update($validated);

        return redirect()->route('store-setting.index')
            ->with('success', 'Pengaturan Toko & Pembayaran berhasil diperbarui.');
    }

    public function testWa(OrderNotificationService $notifier)
    {
        $setting = StoreSetting::current();
        $target = $setting->wa_admin ?: (WaAdminConfig::get()->no_wa ?? Contact::first()?->no_wa ?? '');
        if (empty($target)) {
            return redirect()->route('store-setting.index')
                ->with('error', 'Nomor WhatsApp Admin belum diisi.');
        }

        $res = $notifier->sendTestWa($setting, $target);

        return redirect()->route('store-setting.index')
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }
}
