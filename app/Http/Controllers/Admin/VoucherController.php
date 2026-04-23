<?php
// FILE: app/Http/Controllers/Admin/VoucherController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::latest()->get();
        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        return view('admin.vouchers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'               => 'required|string|max:50|unique:vouchers,code',
            'description'        => 'nullable|string|max:200',
            'type'               => 'required|in:fixed,percent',
            'value'              => 'required|numeric|min:1',
            'min_purchase'       => 'nullable|numeric|min:0',
            'max_discount'       => 'nullable|numeric|min:0',
            'max_uses'           => 'nullable|integer|min:1',
            'max_uses_per_user'  => 'required|integer|min:1',
            'started_at'         => 'nullable|date',
            'expired_at'         => 'nullable|date|after_or_equal:started_at',
        ]);

        // Validasi: persen tidak boleh lebih dari 100
        if ($request->type === 'percent' && $request->value > 100) {
            return back()->withErrors(['value' => 'Diskon persentase tidak boleh lebih dari 100%'])->withInput();
        }

        Voucher::create([
            'code'              => strtoupper($request->code),
            'description'       => $request->description,
            'type'              => $request->type,
            'value'             => $request->value,
            'min_purchase'      => $request->min_purchase ?? 0,
            'max_discount'      => $request->type === 'percent' ? $request->max_discount : null,
            'max_uses'          => $request->max_uses,
            'max_uses_per_user' => $request->max_uses_per_user,
            'is_active'         => true,
            'started_at'        => $request->started_at ?: null,
            'expired_at'        => $request->expired_at ?: null,
        ]);

        return redirect()->route('admin.vouchers.index')
                         ->with('success', 'Voucher berhasil dibuat!');
    }

    public function edit(Voucher $voucher)
    {
        return view('admin.vouchers.edit', compact('voucher'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $request->validate([
            'code'               => 'required|string|max:50|unique:vouchers,code,' . $voucher->id,
            'description'        => 'nullable|string|max:200',
            'type'               => 'required|in:fixed,percent',
            'value'              => 'required|numeric|min:1',
            'min_purchase'       => 'nullable|numeric|min:0',
            'max_discount'       => 'nullable|numeric|min:0',
            'max_uses'           => 'nullable|integer|min:1',
            'max_uses_per_user'  => 'required|integer|min:1',
            'started_at'         => 'nullable|date',
            'expired_at'         => 'nullable|date',
            'is_active'          => 'boolean',
        ]);

        $voucher->update([
            'code'              => strtoupper($request->code),
            'description'       => $request->description,
            'type'              => $request->type,
            'value'             => $request->value,
            'min_purchase'      => $request->min_purchase ?? 0,
            'max_discount'      => $request->type === 'percent' ? $request->max_discount : null,
            'max_uses'          => $request->max_uses,
            'max_uses_per_user' => $request->max_uses_per_user,
            'is_active'         => $request->boolean('is_active'),
            'started_at'        => $request->started_at ?: null,
            'expired_at'        => $request->expired_at ?: null,
        ]);

        return redirect()->route('admin.vouchers.index')
                         ->with('success', 'Voucher berhasil diperbarui!');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return back()->with('success', 'Voucher berhasil dihapus!');
    }
}