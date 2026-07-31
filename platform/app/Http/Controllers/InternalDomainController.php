<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\Tenant;
use App\Services\Domains\PsKzDomainService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InternalDomainController extends Controller
{
    public function __construct(
        private readonly PsKzDomainService $psKzDomainService
    ) {
    }

    public function index()
    {
        $tenants = Tenant::with('domains')->orderByDesc('id')->get();

        return view('internal.domain-onboarding', [
            'tenants' => $tenants,
            'expectedIp' => env('APP_SERVER_IP', ''),
            'pskzConfigured' => $this->psKzDomainService->isConfigured(),
        ]);
    }

    public function store(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'domain' => [
                'required',
                'string',
                'max:190',
                'regex:/^(?:[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?\.)+[a-zA-Z]{2,}$/',
                Rule::unique('domains', 'domain'),
            ],
            'ownership_model' => ['required', Rule::in(['client_owned', 'platform_managed'])],
            'registrar_order_ref' => ['nullable', 'string', 'max:120'],
            'transfer_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $ownershipModel = $validated['ownership_model'];

        Domain::create([
            'tenant_id' => $tenant->id,
            'domain' => strtolower($validated['domain']),
            'type' => 'custom',
            'ownership_model' => $ownershipModel,
            'registrar' => $ownershipModel === 'platform_managed' ? 'ps.kz' : null,
            'registrar_order_ref' => $validated['registrar_order_ref'] ?? null,
            'status' => 'pending',
            'transfer_status' => $ownershipModel === 'platform_managed' ? 'pending' : 'na',
            'transfer_notes' => $validated['transfer_notes'] ?? null,
            'expected_ip' => env('APP_SERVER_IP', ''),
        ]);

        return back()->with('status', 'Домен добавлен. Выполните настройку DNS и отслеживайте передачу клиенту на этой странице.');
    }

    public function verify(Tenant $tenant, Domain $domain)
    {
        abort_unless($domain->tenant_id === $tenant->id, 404);

        $expectedIp = $domain->expected_ip ?: env('APP_SERVER_IP', '');

        if (blank($expectedIp)) {
            return back()->with('status', 'Перед проверкой DNS укажите APP_SERVER_IP в .env.');
        }

        $result = $this->psKzDomainService->verifyDomainDns($domain->domain, $expectedIp);

        $domain->update([
            'resolved_ip' => $result['resolved_ip'],
            'status' => $result['is_valid'] ? 'verified' : 'pending',
            'dns_verified_at' => $result['is_valid'] ? now() : null,
            'last_checked_at' => now(),
        ]);

        return back()->with(
            'status',
            $result['is_valid']
                ? "Домен {$domain->domain} подтвержден и готов к выпуску SSL."
                : "Домен {$domain->domain} пока не указывает на нужный IP. Текущий резолв: {$result['resolved_ip']}."
        );
    }

    public function updateTransfer(Request $request, Tenant $tenant, Domain $domain)
    {
        abort_unless($domain->tenant_id === $tenant->id, 404);

        $validated = $request->validate([
            'transfer_status' => ['required', Rule::in(['na', 'pending', 'in_progress', 'completed'])],
            'transfer_notes' => ['nullable', 'string', 'max:500'],
            'registrar_order_ref' => ['nullable', 'string', 'max:120'],
        ]);

        $domain->update([
            'transfer_status' => $validated['transfer_status'],
            'transfer_notes' => $validated['transfer_notes'] ?? $domain->transfer_notes,
            'registrar_order_ref' => $validated['registrar_order_ref'] ?? $domain->registrar_order_ref,
        ]);

        return back()->with('status', "Статус передачи для {$domain->domain} обновлен.");
    }
}
