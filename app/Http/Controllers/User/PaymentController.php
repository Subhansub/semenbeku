<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Str;
use App\Models\Notification;


class PaymentController extends Controller
{
    // HALAMAN PAYMENT
    public function index()
    {
        $checkout = session('checkout');

        if (!$checkout) {

            return redirect()->route('katalog')
                ->with('error', 'Checkout tidak ditemukan');
        }

        // MULTI PRODUK
        if (isset($checkout['items'])) {

            $products = [];

            $grandTotal = 0;

            foreach ($checkout['items'] as $item) {

                $product = Product::find($item['product_id']);

                if (!$product) {
                    continue;
                }

                $qty = $item['quantity'];

                $subtotal =
                    $product->price * $qty;

                $grandTotal += $subtotal;

                $products[] = [

                    'product' => $product,

                    'quantity' => $qty,

                   'subtotal' => $subtotal,
               ];
            }

            return view(
                'user.payment',
                compact(
                    'checkout',
                    'products',
                    'grandTotal'
                )
            );
        }

        // SINGLE PRODUK (FITUR LAMA)
        $product = Product::findOrFail(
            $checkout['product_id']
        );

        return view(
            'user.payment',
            compact('checkout', 'product')
        );
    }

    // SUBMIT PAYMENT
    public function submit(Request $request)
    {
        $request->validate([
            'payment_method' => 'required',
            'payment_proof'  => 'nullable|image|max:2048',

            'courier'        => 'required|string',
            'service'        => 'required|string',
        ]);

        // AMBIL DATA CHECKOUT DARI SESSION
        $checkout = session('checkout');

        if (!$checkout) {
            return redirect()->route('katalog')
                ->with('error', 'Checkout tidak ditemukan');
        }

        // UPLOAD BUKTI
        $filename = null;

        if ($request->hasFile('payment_proof')) {

            $file = $request->file('payment_proof');

            $filename =
                time() . '_' .
                $file->getClientOriginalName();

            $file->move(
                public_path('uploads/payment'),
                $filename
            );
        }

        // CEK APAKAH MULTI PRODUK
        if (isset($checkout['items'])) {

            foreach ($checkout['items'] as $item) {

                $product = Product::find($item['product_id']);

                if (!$product) {
                    continue;
                }

                $qty = $item['quantity'];

                // BUAT ORDER
                $order = Order::create([

                    'user_id' => auth()->id(),

                    'product_id' => $product->id,

                    'quantity' => $qty,

                    'unit_price' => $product->price,

                    'total_price' => $product->price * $qty,

                    'shipping_address' =>
                        auth()->user()->address,

                    'tracking_code' =>
                        'BBIB-' . strtoupper(Str::random(8)),

                    'status' => 'pending',

                    'payment_status' => 'pending',

                    'payment_method' =>
                        $request->payment_method,

                    'payment_proof' => $filename,
                ]);

                // SHIPPING
                $order->shipping()->create([

                    'courier' => $request->courier,

                    'service' => $request->service,

                    'destination_address' =>
                        auth()->user()->address,

                    'status' => 'preparing',
                ]);

                // NOTIFIKASI
                Notification::create([

                    'title' => 'Pembayaran Baru',

                    'message' =>
                        'User ' .
                        auth()->user()->name .
                        ' mengirim bukti pembayaran untuk Order #' .
                        $order->id,

                    'type' => 'warning',
                ]);
            }

        } else {

            // SINGLE PRODUK (BIAR FITUR LAMA TETAP JALAN)

            $product = Product::findOrFail(
                $checkout['product_id']
            );

            $order = Order::create([

                'user_id' => auth()->id(),

                'customer_name' => auth()->user()->name, // bourampa tambah

                'product_id' => $product->id,

                'quantity' => $checkout['quantity'],

                'unit_price' => $product->price,

                'total_price' =>
                    $product->price *
                    $checkout['quantity'],

                'shipping_address' =>
                    auth()->user()->address,

                'tracking_code' =>
                    'BBIB-' . strtoupper(Str::random(8)),

                'status' => 'pending',

                'payment_status' => 'pending',

                'payment_method' =>
                    $request->payment_method,

                'payment_proof' => $filename,
            ]);

            // SHIPPING
            $order->shipping()->create([

                'courier' => $request->courier,

                'service' => $request->service,

                'destination_address' =>
                    auth()->user()->address,

                'status' => 'preparing',
            ]);

            // NOTIFIKASI
            Notification::create([

                'title' => 'Pembayaran Baru',

                'message' =>
                    'User ' .
                    auth()->user()->name .
                    ' mengirim bukti pembayaran untuk Order #' .
                    $order->id,

                'type' => 'warning',
            ]);
        }

        // HAPUS SESSION
        session()->forget('checkout');

        return redirect('/')->with(
            'success',
            'Pembayaran berhasil dikirim'
        );
    }


    public function buyNow(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        // CEK STOK
        if ($request->quantity > $product->stock) {

            return redirect()->back()
                ->with('error', 'Jumlah melebihi stok');
        }

        // SIMPAN KE SESSION CHECKOUT
        session([
            'checkout' => [
                'product_id' => $product->id,
                'quantity' => $request->quantity,
            ]
        ]);

        // REDIRECT KE HALAMAN PAYMENT
        return redirect()->route('payment.page');
    }
}