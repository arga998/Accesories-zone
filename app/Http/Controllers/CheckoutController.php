<?php
// FILE: app/Http/Controllers/CheckoutController.php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\DetailOrder;
use App\Models\Order;
use App\Models\Product;
use App\Models\Voucher;
use App\Models\VoucherUse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class CheckoutController extends Controller
{
    // ── Format Midtrans order_id: ORD-037 (konsisten) ─────
    private function midtransOrderId(int $orderId): string
    {
        return 'ORD-' . str_pad($orderId, 3, '0', STR_PAD_LEFT);
    }

    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function index()
    {
        $cartItems = Cart::with('product')
                         ->where('user_id', Auth::id())
                         ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                             ->with('error', 'Keranjang kamu kosong!');
        }

        $subtotal = $cartItems->sum(fn($c) => ($c->product->price ?? 0) * $c->quantity);
        $total    = $subtotal;
        $user     = Auth::user();

        return view('checkout.index', compact('cartItems', 'subtotal', 'total', 'user'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'receiver_name' => 'required|string|max:100',
            'phone'         => 'required|string|max:20',
            'address'       => 'required|string',
            'voucher_code'  => 'nullable|string|max:50',
        ]);

        $user  = Auth::user();
        $carts = Cart::with('product')->where('user_id', $user->id)->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')
                             ->with('error', 'Keranjang kosong!');
        }

        // ── Validasi stok sebelum buat order ──────────────
        foreach ($carts as $cart) {
            $product = $cart->product;
            if (!$product || $product->stok < $cart->quantity) {
                return redirect()->route('cart.index')
                                 ->with('error', 'Stok ' . ($product->product_name ?? 'produk') . ' tidak mencukupi!');
            }
        }

        $subtotal = $carts->sum(fn($c) => ($c->product->price ?? 0) * $c->quantity);
        $discount = 0;
        $voucherCode = null;
        $voucherModel = null;

        // Proses voucher
        if ($request->filled('voucher_code')) {
            $voucherModel = Voucher::where('code', strtoupper($request->voucher_code))->first();
            if ($voucherModel) {
                $result = $voucherModel->validate($subtotal, $user->id);
                if ($result['valid']) {
                    $discount    = $result['discount'];
                    $voucherCode = $voucherModel->code;
                }
            }
        }

        $total = max(0, $subtotal - $discount);

        // ── Buat Order ─────────────────────────────────────
        $order = Order::create([
            'user_id'         => $user->id,
            'receiver_name'   => $request->receiver_name,
            'receiver_phone'  => $request->phone,
            'shipping_address'=> $request->address,
            'voucher_code'    => $voucherCode,
            'discount_amount' => $discount,
            'total_price'     => $total,
            'payment_method'  => null,
            'payment_status'  => 'pending',
            'snap_token'      => null,
            'order_date'      => now(),
        ]);

        // ── Catat pemakaian voucher ───────────────────────────
        if ($voucherModel && $discount > 0) {
            VoucherUse::create([
                'voucher_id'      => $voucherModel->id,
                'user_id'         => $user->id,
                'order_id'        => $order->order_id,
                'discount_amount' => $discount,
            ]);
            $voucherModel->increment('used_count');
        }

        // ── Detail Order + Kurangi Stok ────────────────────
        foreach ($carts as $cart) {
            $product = $cart->product;
            $price   = $product->price ?? 0;

            DetailOrder::create([
                'order_id'       => $order->order_id,
                'product_id'     => $cart->product_id,
                'price'          => $price,
                'jumlah'         => $cart->quantity,
                'sub_total'      => $price * $cart->quantity,
                'selected_color' => $cart->selected_color,
            ]);

            // ← KURANGI STOK di sini
            $product->decrement('stok', $cart->quantity);
        }

        // ── Midtrans — pakai format ORD-037 ───────────────
        $midtransId = $this->midtransOrderId($order->order_id);

        try {
            $items = $carts->map(fn($c) => [
                'id'       => (string) $c->product_id,
                'price'    => (int) ($c->product->price ?? 0),
                'quantity' => (int) $c->quantity,
                'name'     => substr($c->product->product_name ?? 'Produk', 0, 50),
            ])->values()->toArray();

            // Tambahkan diskon voucher sebagai item negatif
            if ($discount > 0) {
                $items[] = [
                    'id'       => 'VOUCHER',
                    'price'    => -(int) $discount,
                    'quantity' => 1,
                    'name'     => 'Diskon Voucher (' . $voucherCode . ')',
                ];
            }

            $snapToken = Snap::getSnapToken([
                'transaction_details' => [
                    'order_id'     => $midtransId, // ORD-037
                    'gross_amount' => (int) $total,
                ],
                'customer_details' => [
                    'first_name' => $request->receiver_name,
                    'phone'      => $request->phone,
                    'billing_address' => ['address' => $request->address],
                ],
                'item_details' => $items,
            ]);

            $order->update(['snap_token' => $snapToken]);

        } catch (\Exception $e) {
            \Log::error('Midtrans error: ' . $e->getMessage());
        }

        // ── Kosongkan keranjang ────────────────────────────
        Cart::where('user_id', $user->id)->delete();

        return redirect()->route('checkout.payment', $order->order_id);
    }

    public function payment($id)
    {
        $order = Order::where('order_id', $id)
                      ->where('user_id', Auth::id())
                      ->firstOrFail();

        return view('checkout.payment', compact('order'));
    }

    public function success($id)
    {
        $order = Order::with('details.product')
                      ->where('order_id', $id)
                      ->where('user_id', Auth::id())
                      ->firstOrFail();

        // ── Cek status ke Midtrans pakai format ORD-037 ───
        if ($order->snap_token && !$order->payment_method) {
            try {
                $midtransId = $this->midtransOrderId($order->order_id);
                $status     = Transaction::status($midtransId);
                $label      = $this->resolvePaymentLabel($status);

                if ($label) {
                    $order->update([
                        'payment_method' => $label,
                        'payment_date'   => now(),
                    ]);
                    $order->refresh();
                }

            } catch (\Exception $e) {
                \Log::error('Midtrans status error: ' . $e->getMessage());
            }
        }

        return view('checkout.success', compact('order'));
    }

    public function webhook(Request $request)
    {
        $payload     = $request->all();
        $serverKey   = config('midtrans.server_key');
        $midtransId  = $payload['order_id']     ?? '';
        $statusCode  = $payload['status_code']  ?? '';
        $grossAmount = $payload['gross_amount'] ?? '';

        // Verifikasi signature
        $signature = hash('sha512', $midtransId . $statusCode . $grossAmount . $serverKey);
        if ($signature !== ($payload['signature_key'] ?? '')) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // Format: ORD-037 → ambil angka → 37
        $parts   = explode('-', $midtransId);
        $orderId = (int) ltrim($parts[1] ?? '0', '0');
        if (!$orderId) $orderId = (int) ($parts[1] ?? 0);

        $order = Order::find($orderId);
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $transStatus  = $payload['transaction_status'] ?? '';
        $fraudStatus  = $payload['fraud_status']       ?? '';
        $paymentLabel = $this->resolvePaymentLabel((object) $payload);

        if (($transStatus === 'capture' && $fraudStatus === 'accept')
            || $transStatus === 'settlement') {
            $order->update([
                'payment_status' => 'completed',
                'payment_method' => $paymentLabel,
                'payment_date'   => now(),
            ]);
        } elseif (in_array($transStatus, ['cancel', 'deny', 'expire'])) {
            // Kembalikan stok jika dibatalkan
            foreach ($order->details as $detail) {
                if ($detail->product) {
                    $detail->product->increment('stok', $detail->jumlah);
                }
            }
            $order->update(['payment_status' => 'cancelled']);
        } elseif ($transStatus === 'pending' && $paymentLabel) {
            $order->update(['payment_method' => $paymentLabel]);
        }

        return response()->json(['message' => 'OK']);
    }

    // ── Helper: ubah payment_type → label yang mudah dibaca ─
    private function resolvePaymentLabel(object $status): ?string
    {
        $type = $status->payment_type ?? null;
        if (!$type) return null;

        // QRIS — ambil issuer (GoPay, Dana, OVO, ShopeePay, dll)
        if ($type === 'qris') {
            $issuer = $status->issuer ?? ($status->acquirer ?? null);
            if ($issuer) {
                $issuerMap = [
                    'gopay'     => 'GoPay',
                    'shopeepay' => 'ShopeePay',
                    'dana'      => 'DANA',
                    'ovo'       => 'OVO',
                    'linkaja'   => 'LinkAja',
                ];
                $issuerLabel = $issuerMap[strtolower($issuer)] ?? strtoupper($issuer);
                return 'QRIS (' . $issuerLabel . ')';
            }
            return 'QRIS';
        }

        // E-Wallet langsung
        $walletMap = [
            'gopay'     => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'dana'      => 'DANA',
            'ovo'       => 'OVO',
            'linkaja'   => 'LinkAja',
        ];
        if (isset($walletMap[$type])) return $walletMap[$type];

        // Kartu kredit
        if ($type === 'credit_card') return 'Kartu Kredit/Debit';

        // Transfer Bank — tampilkan nama bank
        if ($type === 'bank_transfer') {
            $vaNumbers = $status->va_numbers ?? [];
            if (is_array($vaNumbers) && !empty($vaNumbers)) {
                $bank = $vaNumbers[0]->bank ?? null;
                if ($bank) {
                    $bankMap = [
                        'bca'     => 'Transfer BCA',
                        'bni'     => 'Transfer BNI',
                        'bri'     => 'Transfer BRI',
                        'mandiri' => 'Transfer Mandiri',
                        'cimb'    => 'Transfer CIMB',
                        'permata' => 'Transfer Permata',
                    ];
                    return $bankMap[strtolower($bank)] ?? 'Transfer ' . strtoupper($bank);
                }
            }
            if (!empty($status->permata_va_number)) return 'Transfer Permata';
            return 'Transfer Bank';
        }

        // Mandiri Bill (echannel)
        if ($type === 'echannel') return 'Mandiri Bill';

        // Minimarket
        if ($type === 'cstore') {
            $store = $status->store ?? null;
            $storeMap = [
                'indomaret'  => 'Indomaret',
                'alfamart'   => 'Alfamart',
                'alfamidi'   => 'Alfamidi',
            ];
            if ($store && isset($storeMap[strtolower($store)])) {
                return 'Minimarket ' . $storeMap[strtolower($store)];
            }
            return 'Minimarket';
        }

        return ucwords(str_replace('_', ' ', $type));
    }
}