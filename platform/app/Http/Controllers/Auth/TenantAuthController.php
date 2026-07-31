<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.tenant-login', ['tenant' => tenant()]);
    }

    public function login(Request $request)
    {
        $tenant = tenant();

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()->with('status', 'Неверный email или пароль.');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if (! $user) {
            return back()->with('status', 'Ошибка авторизации.');
        }

        $isInternalAdmin = $user->role === 'internal_admin';
        $isTenantAdmin = $user->role === 'tenant_admin' && (int) $user->tenant_id === (int) $tenant->id;

        if (! $isInternalAdmin && ! $isTenantAdmin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->with('status', 'У вас нет доступа к этому магазину.');
        }

        return redirect()->route('tenant.admin.analytics.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('tenant.login');
    }
}
