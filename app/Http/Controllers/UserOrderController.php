<?php

namespace App\Http\Controllers;

use App\Models\Order;
//use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserOrderController extends Controller
{
    public function index()
    {
        $customer = Customer::where('email', Auth::user()->email)->first();

        if (!$customer) {
            $orders = collect();
        } else {
            $orders = Order::where('user_id', $customer->id)
                ->latest()
                ->get();
        }

        return view('user.orders.index', compact('orders'));
    }

    public function destroy($id)
    {
        $order = \App\Models\Order::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // hanya bisa hapus pending / cancelled
        if (!in_array($order->status, ['pending', 'cancelled'])) {
            return back()->with('error', 'Pesanan tidak bisa dihapus');
        }

        $order->delete();

        return back()->with('success', 'Pesanan berhasil dihapus');
    }
}