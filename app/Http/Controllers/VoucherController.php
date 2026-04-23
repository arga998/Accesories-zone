<?php
// FILE: app/Http/Controllers/VoucherController.php
// Controller untuk customer check & apply voucher

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoucherController extends Controller
{
    /**
     * AJAX: Cek & preview diskon voucher
     * POST /voucher/check
     */
    public function check(Request $request)
    {
        $request->validate([
            'code'     => 'required|string',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $voucher = Voucher::where('code', strtoupper($request->code))->first();

        if (!$voucher) {
            return response()->json(['valid' => false, 'message' => 'Kode voucher tidak ditemukan.']);
        }

        $result = $voucher->validate((float) $request->subtotal, Auth::id());

        if (!$result['valid']) {
            return response()->json(['valid' => false, 'message' => $result['message']]);
        }

        return response()->json([
            'valid'        => true,
            'message'      => $result['message'],
            'discount'     => $result['discount'],
            'discount_fmt' => 'Rp' . number_format($result['discount'], 0, ',', '.'),
            'final_total'  => (float) $request->subtotal - $result['discount'],
            'final_fmt'    => 'Rp' . number_format((float) $request->subtotal - $result['discount'], 0, ',', '.'),
        ]);
    }
}