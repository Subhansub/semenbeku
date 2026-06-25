<?php

namespace App\Http\Controllers;

use App\Models\Order;
//use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class TrackingController extends Controller
{
    public function myOrders()
    {
        // cari customer berdasarkan email user login
        $customer = user::where(
            'email',
            Auth::user()->email
        )->first();

        // kalau customer tidak ada
        if (!$customer) {

            $orders = collect();

            return view('tracking.my-orders', compact('orders'));
        }

        // ambil semua order customer
        $orders = Order::where(
            'user_id',
            $customer->id
        )->latest()->get();

        return view('tracking.my-orders', compact('orders'));
    }
}