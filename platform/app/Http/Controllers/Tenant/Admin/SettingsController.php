<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Services\Media\CloudinaryMediaService;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function __construct(
        private readonly CloudinaryMediaService $cloudinaryMediaService
    ) {
    }

    public function edit()
    {
        $tenant = tenant();

        return view('tenant.admin.settings.edit', compact('tenant'));
    }

    public function update(Request $request)
    {
        $tenant = tenant();

        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:60'],
            'hero_title' => ['nullable', 'string', 'max:140'],
            'hero_subtitle' => ['nullable', 'string', 'max:240'],
            'logo_url' => ['nullable', 'url'],
            'logo_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $data = $tenant->data ?? [];
        $branding = $data['branding'] ?? [];
        $hero = $data['hero'] ?? [];

        $logoUrl = $validated['logo_url'] ?? ($branding['logo_url'] ?? null);
        if ($request->hasFile('logo_file')) {
            $logoUrl = $this->cloudinaryMediaService->uploadLocalFile(
                $request->file('logo_file'),
                'tenants/' . $tenant->slug . '/branding',
                true,
                'logo_file'
            ) ?? $logoUrl;
        }

        $branding['logo_url'] = $logoUrl;
        $hero['title'] = $validated['hero_title'] ?? null;
        $hero['subtitle'] = $validated['hero_subtitle'] ?? null;

        $tenant->update([
            'name' => $validated['shop_name'],
            'city' => $validated['city'],
            'phone' => $validated['phone'],
            'data' => array_merge($data, [
                'branding' => $branding,
                'hero' => $hero,
            ]),
        ]);

        return back()->with('status', 'Настройки обновлены.');
    }
}
