<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;

class CartController extends Controller
{
    // 🛒 HALAMAN CART (INI YANG ERROR TADI)
    public function index()
    {
    $sessionId = session()->getId();

    $cart = Cart::with('items.product')
        ->where('user_id', auth()->id())
        ->first();
    
    return view('user.cart.index', compact('cart'));
    }

    // ➕ ADD TO CART
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'nullable|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        $qty = $request->quantity ?? 1;

        // cari / buat cart user
        $cart = Cart::firstOrCreate(
            [
                'user_id' => auth()->id()
            ],
            [
                'session_id' => session()->getId()
            ]
        );

        // cek apakah produk sudah ada di cart
        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($item) {

            $item->qty += $qty;
            $item->save();

        } else {

            CartItem::create([
                'cart_id'   => $cart->id,
                'product_id'=> $product->id,
                'qty'       => $qty,
                'price'     => $product->price
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil masuk ke keranjang');
    }


    // ❌ REMOVE
    public function remove($id)
    {
        $sessionId = session()->getId();

        $cart = Cart::where('user_id', auth()->id())->first();

        if ($cart) {
            CartItem::where('cart_id', $cart->id)
                ->where('product_id', $id)
                ->delete();
        }

        return back()->with('success', 'Produk dihapus dari keranjang');
    }

    // 🧹 CLEAR
    public function clear()
    {

        $cart = Cart::where('user_id', auth()->id())->first();

        if ($cart) {
            $cart->items()->delete();
        }

        return back()->with('success', 'Keranjang dikosongkan');
    }
    public function checkoutSelected(Request $request)
    {
        $request->validate([
            'selected_items' => 'required|array'
        ]);

        // AMBIL SEMUA ITEM YANG DICENTANG
        $cartItems = CartItem::with('product')
            ->whereIn('id', $request->selected_items)
            ->get();

        if ($cartItems->count() == 0) {

            return back()->with(
                'error',
                'Produk tidak ditemukan'
            );
        }

        $checkoutItems = [];

        foreach ($cartItems as $item) {

            $checkoutItems[] = [

                'product_id' =>
                    $item->product_id,

                'quantity' =>
                    $item->qty ??
                    $item->quantity ??
                    1,
            ];
        }

        // SIMPAN KE SESSION
        session([
            'checkout' => [
                'items' => $checkoutItems
            ]
        ]);

        return redirect()->route('payment.page');
    }
    
}