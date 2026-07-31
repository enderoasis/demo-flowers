<?php

namespace App\Services\Domains;

use Illuminate\Support\Facades\Http;

class PsKzDomainService
{
    public function isConfigured(): bool
    {
        return filled(config('services.pskz.api_url'))
            && filled(config('services.pskz.api_key'))
            && filled(config('services.pskz.api_secret'));
    }

    public function verifyDomainDns(string $domain, string $expectedIp): array
    {
        $resolvedIp = gethostbyname($domain);

        return [
            'domain' => $domain,
            'expected_ip' => $expectedIp,
            'resolved_ip' => $resolvedIp,
            'is_valid' => $resolvedIp === $expectedIp,
        ];
    }

    public function apiHealthcheck(): array
    {
        if (! $this->isConfigured()) {
            return [
                'ok' => false,
                'message' => 'PS.kz credentials are not configured.',
            ];
        }

        $response = Http::withHeaders([
            'X-API-KEY' => config('services.pskz.api_key'),
            'X-API-SECRET' => config('services.pskz.api_secret'),
        ])->get(rtrim(config('services.pskz.api_url'), '/') . '/health');

        return [
            'ok' => $response->successful(),
            'status' => $response->status(),
            'body' => $response->json(),
        ];
    }

    public function domainTransferChecklist(string $domain): array
    {
        return [
            'domain' => $domain,
            'steps' => [
                'Verify domain is purchased under platform account.',
                'Ensure domain DNS A record points to APP_SERVER_IP.',
                'Verify SSL and tenant routing are active.',
                'Collect client registrar account details for transfer.',
                'Initiate registrar transfer and set status to in_progress.',
                'Confirm transfer completion and set status to completed.',
            ],
        ];
    }
}
