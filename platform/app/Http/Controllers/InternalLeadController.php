<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InternalLeadController extends Controller
{
    public function index()
    {
        $leads = Lead::with('tenant')->latest('id')->get();
        $tenants = Tenant::orderByDesc('id')->get();

        return view('internal.leads', compact('leads', 'tenants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:60'],
            'whatsapp' => ['nullable', 'string', 'max:60'],
            'instagram' => ['nullable', 'string', 'max:120'],
            'source' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:800'],
        ]);

        Lead::create(array_merge($validated, [
            'status' => 'new',
        ]));

        return back()->with('status', 'Лид добавлен.');
    }

    public function updateStatus(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['new', 'researched', 'demo_sent', 'negotiation', 'won', 'lost'])],
        ]);

        $lead->update([
            'status' => $validated['status'],
            'last_contact_at' => now(),
        ]);

        return back()->with('status', "Статус лида #{$lead->id} обновлен.");
    }

    public function linkTenant(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'tenant_id' => ['required', 'integer', 'exists:tenants,id'],
        ]);

        $tenant = Tenant::findOrFail($validated['tenant_id']);

        $lead->update([
            'tenant_id' => $tenant->id,
            'demo_url' => $tenant->demo_url,
        ]);

        $tenant->update([
            'lead_id' => $lead->id,
            'demo_expires_at' => $tenant->demo_expires_at ?: now()->addDays(14),
        ]);

        return back()->with('status', "Лид #{$lead->id} привязан к тенанту {$tenant->slug}.");
    }

    public function markDemoSent(Lead $lead)
    {
        $lead->update([
            'status' => 'demo_sent',
            'demo_sent_at' => now(),
            'last_contact_at' => now(),
        ]);

        if ($lead->tenant && ! $lead->tenant->demo_expires_at) {
            $lead->tenant->update([
                'demo_expires_at' => now()->addDays(14),
            ]);
        }

        return back()->with('status', "Для лида #{$lead->id} отмечена отправка демо.");
    }

    public function extendDemo(Lead $lead)
    {
        if (! $lead->tenant) {
            return back()->with('status', 'Сначала привяжите лид к тенанту.');
        }

        $currentExpiry = $lead->tenant->demo_expires_at;
        $from = $currentExpiry && $currentExpiry->isFuture() ? $currentExpiry : now();

        $lead->tenant->update([
            'demo_expires_at' => $from->copy()->addDays(7),
            'status' => 'demo',
        ]);

        return back()->with('status', "Срок демо для лида #{$lead->id} продлен на 7 дней.");
    }
}
