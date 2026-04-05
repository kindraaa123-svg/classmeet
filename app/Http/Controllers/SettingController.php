<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        return $this->renderPage('superadmin.setting', [
            'websiteSetting' => Setting::first(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $payload = $request->validate([
            'website_name' => ['required', 'string', 'max:120'],
            'website_tagline' => ['nullable', 'string', 'max:180'],
            'website_logo' => ['nullable', 'image', 'max:2048'],
            'website_logo_cropped' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:120'],
            'support_info' => ['nullable', 'string'],
            'login_ribbon_text' => ['nullable', 'string', 'max:80'],
            'login_welcome_title' => ['nullable', 'string', 'max:180'],
            'login_welcome_description' => ['nullable', 'string'],
            'login_form_lead' => ['nullable', 'string', 'max:180'],
        ]);

        $setting = Setting::firstOrCreate([]);
        $updateData = collect($payload)->except(['website_logo', 'website_logo_cropped'])->toArray();

        if (! empty($payload['website_logo_cropped'])) {
            $croppedPath = $this->storeCroppedLogo($payload['website_logo_cropped']);
            if ($croppedPath) {
                if (! empty($setting->website_logo)) {
                    Storage::disk('public')->delete($setting->website_logo);
                }
                $updateData['website_logo'] = $croppedPath;
            }
        } elseif ($request->hasFile('website_logo')) {
            if (! empty($setting->website_logo)) {
                Storage::disk('public')->delete($setting->website_logo);
            }
            $updateData['website_logo'] = $request->file('website_logo')->store('logos', 'public');
        }

        $setting->update($updateData);

        return back()->with('success', 'Pengaturan website berhasil diperbarui.');
    }

    private function storeCroppedLogo(string $dataUrl): ?string
    {
        if (! preg_match('/^data:image\/(\w+);base64,/', $dataUrl, $matches)) {
            return null;
        }

        $extension = strtolower($matches[1] ?? 'png');
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $extension = 'png';
        }

        $base64 = substr($dataUrl, strpos($dataUrl, ',') + 1);
        $binary = base64_decode(str_replace(' ', '+', $base64));
        if ($binary === false) {
            return null;
        }

        $path = 'logos/logo_'.now()->format('YmdHis').'_' . Str::random(6) . '.' . $extension;
        Storage::disk('public')->put($path, $binary);

        return $path;
    }
}
