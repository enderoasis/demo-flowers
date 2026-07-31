<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        $supported = config('storefront.supported_locales', ['ru', 'kk']);

        if (in_array($locale, $supported, true)) {
            session(['locale' => $locale]);
        }

        return redirect()->back();
    }
}
