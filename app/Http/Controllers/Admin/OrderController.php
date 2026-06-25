<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, ActivityLog, Shipping, Product, User}; //customer cepe ma nh kai user
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Notification;

class OrderController extends Controller
{
    
    // LIST ORDER
    public function index(Request $request)
    {
        $query = Order::with(['user', 'product']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($c) use ($search) {
                    $c->where('name', 'like', "%{$search}%");
                })
                ->orWhere('id', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        $statusOptions = [
            'pending',
            'processing',
            'shipped',
            'completed',
            'cancelled'
        ];

        return view('admin.orders.index', compact('orders', 'statusOptions'));
    }

    // TRACKING
    public function show($id)
    {
        $order = Order::with(['user', 'product', 'shipping'])
            ->findOrFail($id);   // ini bener, $id dari parameter

        return view('admin.orders.show', compact('order'));
    }

    public function tracking(Request $request)
    {
        $request->validate([
            'code' => 'required'
        ]);

        $order = \App\Models\Order::with([
            'product',
            'shipping'
        ])->where(
            'tracking_code',
            $request->code
        )->first();

        if (!$order) {

            return response()->json([
                'success' => false
            ]);
        }

        return response()->json([
            'success' => true,
            'order' => $order
        ]);
    }

    // UPDATE STATUS
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        $oldStatus = $order->status;

        $order->update([
            'status' => $request->status,
        ]);

        if ($request->status === 'shipped') {
            $order->update(['shipped_at' => now()]);
            // pesananan terkirim
            Notification::create([
                'title' => 'Pesanan Dikirim',
                'message' =>
                    'Order #' .
                    $order->id .
                    ' sedang dikirim',
                'type' => 'info',
            ]);
        }

        if ($request->status === 'completed') {
            $order->update(['completed_at' => now()]);
        
        // status selesai
            Notification::create([

                'title' => 'Pesanan Selesai',

                'message' =>
                    'Order #' .
                    $order->id .
                    ' telah selesai',

                'type' => 'success',
            ]);
        }

        // STATUS DIBATALKAN
        if ($request->status === 'cancelled') {

            Notification::create([

                'title' => 'Pesanan Dibatalkan',

                'message' =>
                    'Order #' .
                    $order->id .
                    ' dibatalkan',

                'type' => 'danger',
            ]);
        }

        //activity log
               ActivityLog::create([
                'description' => "Status pesanan #{$order->id} berubah dari {$oldStatus} → {$request->status}",
                'color' => '#3b82f6',
                'user_id' => auth()->id(),
            ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui');
    }

    // STORE ORDER
    public function store(Request $request)
    {
        
        $request->validate([

            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            
            //'payment_method' => 'required|string',
            //'payment_proof' => 'nullable|image|max:2048',

            //'courier' => 'required|string',
            //'service' => 'required|string',
        ]);

        $user = auth()->user();
        $product = Product::findOrFail($request->product_id);

        //if ($user->role !== 'user') {
        //    return back()->with('error', '');
        //}

        // CEK STOK HABIS
        if ($product->stock <= 0) {
            return back()->with('error', 'Stok produk habis');
        }

        // CEK JUMLAH PEMBELIAN
        if ($request->quantity > $product->stock) {
            return back()->with( 'error', 'Jumlah melebihi stok tersedia');
        }

        session([
            'checkout' => [
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'courier' => $request->courier,
                'service' => $request->service,
            ]
        ]);

        return redirect()->route('payment.page');

        // SIMPAN SHIPPING
        Shipping::create([
            'order_id' => $order->id,
            'courier' => $request->courier,
            'service' => $request->service,
            'destination_address' => $user->address,
        ]);

        return redirect()->route('payment.page', $order->id)
            ->with('success', 'Lanjutkan pembeyaran');
    }

    // EDIT
    public function edit(Order $order)
    {
        $products = Product::all();
        return view('admin.orders.edit', compact('order','products'));
    }

    // UPDATE
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        $product = Product::findOrFail($request->product_id);

        $order->update([
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'unit_price' => $product->price,
            'total_price' => $product->price * $request->quantity,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil diupdate');
    }

    // DELETE
    public function destroy($id)
    {

        $order = Order::findOrFail($id);

        $order->delete();

        return back()->with(
            'success',
            'Pesanan berhasil dihapus'
        );
    }

    // APPROVE PAYMENT 
    public function approvePayment($id)
    {
        // AMBIL ORDER + PRODUCT
        $order = Order::with('product')->findOrFail($id);

        if ($order->payment_status == 'paid') {

            return back()->with(
                'error',
                'Pesanan sudah dibayar'
            );
        }

        // UPDATE ORDER
        $order->update([
            'payment_status' => 'paid',
            'status'         => 'processing'
        ]);

        // NOTIFIKASI
        Notification::create([
            'title' => 'Pembayaran Disetujui',
            'message' =>
                'Pembayaran Order #' .
                $order->id .
                ' telah disetujui admin',
            'type' => 'success',
        ]);

        // AMBIL PRODUCT
        $product = $order->product;

        // CEK PRODUCT ADA
        if ($product) {

            // STOK SEBELUM
            $before = $product->stock;

            // KURANGI STOK
            $product->stock -= $order->quantity;

            $product->save();

            // STOCK LOG
            \App\Models\StockLog::create([
                'product_id'      => $product->id,
                'user_id'         => auth()->id(),
                'type'            => 'out',
                'quantity_before' => $before,
                'quantity_change' => -$order->quantity,
                'quantity_after'  => $product->stock,
                'reason'          => 'Pembayaran disetujui Order #' . $order->id,
            ]);

            // ACTIVITY LOG
            \App\Models\ActivityLog::create([
                'description' =>
                    "Stok {$product->name} berkurang karena pembayaran Order #{$order->id} disetujui",

                'color'   => '#ef4444',
                'user_id' => auth()->id(),
            ]);
        }

        return back()->with(
            'success',
            'Pembayaran disetujui & stok dikurangi'
        );
    }

    // REJECT PAYMENT
    public function rejectPayment(Request $request, $id)
    {
        $request->validate([
            'reject_reason' => 'required|string|max:255'
        ]);

        $order = Order::findOrFail($id);

        $order->update([
            'payment_status' => 'rejected',
            'status' => 'cancelled',
            'reject_reason' => $request->reject_reason,
        ]);

        // NOTIFIKASI
        Notification::create([

            'title' => 'Pembayaran Ditolak',

            'message' =>
                'Pembayaran Order #' .
                $order->id .
                ' ditolak admin',

            'type' => 'danger',
        ]);

        return back()->with(
            'error',
            'Pembayaran ditolak'
        );
    }

    // PAYMENT PAGE
    public function payment(Order $order)
    {
        return view('user.payment', compact('order'));
    }

    // SUBMIT PAYMENT (FIXED)
    public function submitPayment(Request $request, Order $order)
    {
        $request->validate([
            'payment_method' => 'required',
            'payment_proof'  => 'nullable|image|max:2048',
        ]);


        // GENERATE FILE BARU
        $filename = null;

        if ($request->hasFile('payment_proof')) {

            $file = $request->file('payment_proof');

            // NAMA UNIK
            $filename =
                time() . '_' . uniqid() . '.' .
                $file->getClientOriginalExtension();

            $file->move(
                public_path('uploads/payment'),
            $filename
            );
        }

        // PERBAIKAN PENTING: pastikan payment_method & proof tersimpan
        $order->update([
            'payment_method' => $request->payment_method,
            'payment_proof'  => $filename,
            'payment_status' => 'processing', // supaya admin bisa verifikasi/bouvepe sapodana pending
        ]);

        //bourampa tambah
        Notification::create([
            'title' => 'Pembayaran Baru',
            'message' =>
            'User ' .
            auth()->user()->name .
            ' mengirim bukti pembayaran Order #' .
            $order->id,

            'type' => 'warning',
        ]);

        return redirect()
            ->route('tracking.index')
            ->with('success', 'Pembayaran berhasil dikirim');
    }

    public function trackingIndex()
    {
        return view('tracking.index');
    }

    //public function myOrders()
    //{
    //    $orders = Order::with(['product',  'shipping'])
    //        ->where('user_id', auth()->id())
    //        ->latest()
    //        ->paginate(10);
    //    return view('user.orders.index', compact('orders'));
    //}

    public function myOrders(Request $request)
    {
        $query = Order::with(['product', 'shipping'])
            ->where('user_id', auth()->id());

        if ($request->status) {
            switch ($request->status) {

                case 'pending':
                    $query->where('payment_status', 'unpaid');
                    break;

                case 'processing':
                    $query->where('status', 'processing');
                    break;

                case 'shipped':
                    $query->where(function ($q) {
                        $q->where('status', 'shipped')
                          ->orWhereHas('shipping', function ($s) {
                              $s->whereIn('status', ['picked_up', 'in_transit']);
                          });
                    });
                    break;

                case 'completed':
                    $query->where(function ($q) {
                        $q->where('status', 'completed')
                          ->orWhereHas('shipping', function ($s) {
                              $s->where('status', 'delivered');
                          });
                    });
                    break;

                case 'cancelled':
                    $query->where('status', 'cancelled');
                    break;
            }
        }

        $orders = $query->latest()->paginate(10);

        return view('user.orders.index', compact('orders'));
    }

   public function checkoutFromCart()
    {
        $cart = \App\Models\Cart::where('user_id', auth()->id())
            ->with('items')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {

            return back()->with(
                'error',
                'Keranjang kosong'
            );
        }

        $lastOrder = null;

        foreach ($cart->items as $item) {

            $order = \App\Models\Order::create([

                'user_id' => auth()->id(),
                'product_id' => $item->product_id,
                'quantity' => $item->qty,
                'unit_price' => $item->price,
                'total_price' => $item->qty * $item->price,

                'tracking_code' =>
                    'BBIB-' . strtoupper(\Str::random(8)),

                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => '-',
            ]);

            // NOTIFIKASI ADMIN
            Notification::create([

                'title' => 'Pesanan Baru',

                'message' =>
                    'Pesanan baru #' .
                    $order->id .
                    ' telah dibuat oleh ' .
                    auth()->user()->name,

                'type' => 'success',
            ]);

            // SIMPAN ORDER TERAKHIR
            $lastOrder = $order;
        }

        // HAPUS CART
        $cart->items()->delete();

        return redirect()->route(
            'tracking.index',
            [
                'code' => $lastOrder->tracking_code
            ]
        )->with(
        'success',
        'Checkout berhasil'
        );
    }
}