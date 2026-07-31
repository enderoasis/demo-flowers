<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use Illuminate\Http\Request;

class InternalTlsController extends Controller
{
    public function allow(Request $request)
    {
        $domain = strtolower((string) $request->query('domain', ''));

        if (! preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/', $domain)) {
            return response('forbidden', 403);
        }

        $allowed = [];

        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        if ($appHost) {
            $allowed[] = strtolower($appHost);
        }

        $additional = array_filter(array_map('trim', explode(',', (string) env('TLS_ALLOW_ADDITIONAL_DOMAINS', ''))));
        $allowed = array_merge($allowed, array_map('strtolower', $additional));

        if (in_array($domain, $allowed, true)) {
            return response('ok', 200);
        }

        $exists = Domain::query()->where('domain', $domain)->exists();

        return $exists
            ? response('ok', 200)
            : response('forbidden', 403);
    }
}
