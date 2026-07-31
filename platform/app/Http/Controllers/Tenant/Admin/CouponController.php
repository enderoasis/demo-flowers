<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index()
    {
        $tenant = tenant();

        $coupons = Coupon::query()
            ->where('tenant_id', $tenant->id)
            ->latest('id')
            ->get();

        return view('tenant.admin.coupons.index', compact('tenant', 'coupons'));
    }

    public function store(Request $request)
    {
        $tenant = tenant();

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:60'],
            'discount_type' => ['required', Rule::in(['percent', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'min:0.01'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
        ]);

        Coupon::create([
            'tenant_id' => $tenant->id,
            'code' => mb_strtoupper(trim($validated['code'])),
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'usage_limit' => $validated['usage_limit'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('status', 'Купон добавлен.');
    }

    public function update(Request $request, Coupon $coupon)
    {
        $tenant = tenant();
        abort_unless((int) $coupon->tenant_id === (int) $tenant->id, 404);

        $validated = $request->validate([
            'discount_type' => ['required', Rule::in(['percent', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'min:0.01'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $coupon->update([
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'usage_limit' => $validated['usage_limit'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return back()->with('status', 'Купон обновлен.');
    }

    public function destroy(Coupon $coupon)
    {
        $tenant = tenant();
        abort_unless((int) $coupon->tenant_id === (int) $tenant->id, 404);

        $coupon->delete();

        return back()->with('status', 'Купон удален.');
    }
}
