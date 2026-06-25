<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Shipping;
use App\Models\Order;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $shippings = \App\Models\Shipping::with(['order.user', 'order.product'])
            ->latest()
            ->paginate(20);

        return view('admin.shipping.index', compact('shippings'));
    }

    public function create()
    {
        $orders = Order::whereDoesntHave('shipping')
            ->whereIn('status', ['processing', 'pending'])
            ->with('user')
            ->get();

        return view('admin.shipping.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id'           => 'required|exists:orders,id',
            'courier'            => 'required|string|max:50',
        'service'             => 'required|string|max:50', // TAMBAH INI
            'tracking_number'    => 'nullable|string|max:100',
            'origin_address'     => 'nullable|string',
            'destination_address'=> 'nullable|string',
            'estimated_delivery' => 'nullable|date',
        ]);

        // cek jika sudah ada shipping
        $shipping = Shipping::updateOrCreate(
            ['order_id' => $data['order_id']],
            [
                'courier' => $data['courier'],
            'service'             => $data['service'], // TAMBAH INI
                'tracking_number' => $data['tracking_number'] ?? null,
                'origin_address' => $data['origin_address'] ?? null,
                'destination_address' => $data['destination_address'] ?? null,
                'estimated_delivery' => $data['estimated_delivery'] ?? null,
                'status' => 'preparing',
            ]
        );

        // update order status
        $order = Order::find($data['order_id']);

        if ($order) {
            $order->update([
                'status' => 'processing',
            ]);
        }

        return redirect()
            ->route('admin.shipping.index')
            ->with('success', 'Data pengiriman berhasil disimpan.');
    }

    public function show(Shipping $shipping)
    {
        $shipping->load('order.user', 'order.product');
        return view('admin.shipping.show', compact('shipping'));
    }

    public function edit(Shipping $shipping)
    {
        return view('admin.shipping.edit', compact('shipping'));
    }

    public function update(Request $request, Shipping $shipping)
    {
        $data = $request->validate([
            'courier'            => 'required|string|max:50',
            'service'            => 'required|string|max:50',
            'tracking_number'    => 'nullable|string|max:100',
            'status'             => 'required|in:preparing,picked_up,in_transit,delivered,failed',
            'estimated_delivery' => 'nullable|date',
        ]);

        $shipping->update([
            'courier'             => $data['courier'],
            'service'             => $data['service'],
            'tracking_number'     => $data['tracking_number'],
            'status'              => $data['status'],
            'estimated_delivery'  => $data['estimated_delivery'] ?? null,
        ]);

        // SINKRON STATUS ORDER
        $order = $shipping->order;

        if ($order) {

            // jika pengiriman selesai
            if ($data['status'] == 'delivered') {

                $order->update([
                    'status' => 'completed'
                ]);

            // jika gagal
            } elseif ($data['status'] == 'failed') {

            $order->update([
                'status' => 'cancelled'
            ]);

            // jika sedang dikirim
            } elseif (in_array($data['status'], ['picked_up', 'in_transit'])) {

                $order->update([
                    'status' => 'shipped'
                ]);

            // selain itu = processing
            } else {

                $order->update([
                    'status' => 'processing'
                ]);
            }
        }

        return redirect()
            ->route('admin.shipping.index')
            ->with('success', 'Data pengiriman diperbarui.');
    }

    public function updateTracking(Request $request, Shipping $shipping)
    {
        $request->validate([
            'tracking_number' => 'required|string|max:100'
        ]);

        $shipping->update([
            'tracking_number' => $request->tracking_number
        ]);

        return back()->with('success', 'Nomor resi diperbarui.');
    }

    public function destroy(Shipping $shipping)
    {
        // hapus data shipping
        $shipping->delete();

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Data pengiriman berhasil dihapus.');
    }
}