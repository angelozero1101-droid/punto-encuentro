<?php

namespace App\Http\Controllers;

use App\Models\AdminActivityLog;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminCouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::query()->latest()->paginate(20);

        return view('admin.promociones', compact('coupons'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'regex:/^[A-Za-z0-9_-]+$/', 'unique:coupons,code'],
            'discount_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'gt:0', 'max:100000'],
            'minimum_subtotal' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'max_uses' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        if ($data['discount_type'] === 'percentage' && (float) $data['discount_value'] > 100) {
            return back()->withErrors(['discount_value' => 'El porcentaje no puede superar 100%.'])->withInput();
        }

        $data['code'] = strtoupper($data['code']);
        $data['active'] = true;
        $coupon = Coupon::create($data);
        AdminActivityLog::record('promocion.creada', $coupon, ['code' => $coupon->code]);

        return back()->with('success', 'La promoción se creó correctamente.');
    }

    public function destroy(Coupon $coupon)
    {
        $code = $coupon->code;
        $coupon->update(['active' => false]);
        AdminActivityLog::record('promocion.deshabilitada', $coupon, ['code' => $code]);

        return back()->with('success', 'La promoción fue deshabilitada; se conserva para el historial de pedidos.');
    }
}
