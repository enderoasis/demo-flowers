<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function edit()
    {
        $tenant = tenant();

        return view('tenant.admin.content.edit', compact('tenant'));
    }

    public function update(Request $request)
    {
        $tenant = tenant();

        $validated = $request->validate([
            'contact_title_ru' => ['nullable', 'string', 'max:140'],
            'contact_body_ru' => ['nullable', 'string', 'max:4000'],
            'contact_title_kk' => ['nullable', 'string', 'max:140'],
            'contact_body_kk' => ['nullable', 'string', 'max:4000'],
            'delivery_title_ru' => ['nullable', 'string', 'max:140'],
            'delivery_body_ru' => ['nullable', 'string', 'max:4000'],
            'delivery_title_kk' => ['nullable', 'string', 'max:140'],
            'delivery_body_kk' => ['nullable', 'string', 'max:4000'],
            'payment_title_ru' => ['nullable', 'string', 'max:140'],
            'payment_body_ru' => ['nullable', 'string', 'max:4000'],
            'payment_title_kk' => ['nullable', 'string', 'max:140'],
            'payment_body_kk' => ['nullable', 'string', 'max:4000'],
            'seo_home_title' => ['nullable', 'string', 'max:160'],
            'seo_home_description' => ['nullable', 'string', 'max:255'],
            'seo_delivery_title' => ['nullable', 'string', 'max:160'],
            'seo_delivery_description' => ['nullable', 'string', 'max:255'],
            'seo_contact_title' => ['nullable', 'string', 'max:160'],
            'seo_contact_description' => ['nullable', 'string', 'max:255'],
            'seo_payment_title' => ['nullable', 'string', 'max:160'],
            'seo_payment_description' => ['nullable', 'string', 'max:255'],
        ]);

        $data = $tenant->data ?? [];
        $seo = $data['seo'] ?? [];

        $tenant->update([
            'data' => array_merge($data, [
                'content' => [
                    'contact' => $this->buildLocaleContent($validated, 'contact'),
                    'delivery' => $this->buildLocaleContent($validated, 'delivery'),
                    'payment' => $this->buildLocaleContent($validated, 'payment'),
                ],
                'seo' => array_merge($seo, [
                    'home' => [
                        'title' => $validated['seo_home_title'] ?? null,
                        'description' => $validated['seo_home_description'] ?? null,
                    ],
                    'delivery' => [
                        'title' => $validated['seo_delivery_title'] ?? null,
                        'description' => $validated['seo_delivery_description'] ?? null,
                    ],
                    'contact' => [
                        'title' => $validated['seo_contact_title'] ?? null,
                        'description' => $validated['seo_contact_description'] ?? null,
                    ],
                    'payment' => [
                        'title' => $validated['seo_payment_title'] ?? null,
                        'description' => $validated['seo_payment_description'] ?? null,
                    ],
                ]),
            ]),
        ]);

        return back()->with('status', 'Контент и SEO обновлены.');
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, array<string, string|null>>
     */
    private function buildLocaleContent(array $validated, string $page): array
    {
        return [
            'ru' => [
                'title' => $validated["{$page}_title_ru"] ?? null,
                'body' => $validated["{$page}_body_ru"] ?? null,
            ],
            'kk' => [
                'title' => $validated["{$page}_title_kk"] ?? null,
                'body' => $validated["{$page}_body_kk"] ?? null,
            ],
        ];
    }
}
