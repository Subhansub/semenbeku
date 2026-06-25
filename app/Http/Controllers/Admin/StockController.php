<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Product, StockLog, ActivityLog};
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $products   = Product::with('category')->orderBy('stock')->paginate(20);
        $criticals  = Product::whereColumn('stock', '<=', 'min_stock')->count();
        $recentLogs = StockLog::with(['product', 'user'])->latest()->take(10)->get();
        return view('admin.stock.index', compact('products', 'criticals', 'recentLogs'));
    }

    public function adjust(Request $request)
    {
        $request->validate([
            'product_id'      => 'required|exists:products,id',
            'quantity_change' => 'required|integer',
            'type'            => 'required|in:in,out,adjustment',
            'reason'          => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);
        $before  = $product->stock;
        $after   = max(0, $before + $request->quantity_change);

        StockLog::create([
            'product_id'      => $product->id,
            'user_id'         => auth()->id(),
            'type'            => $request->type,
            'quantity_before' => $before,
            'quantity_change' => $request->quantity_change,
            'quantity_after'  => $after,
            'reason'          => $request->reason,
        ]);

        $product->update(['stock' => $after]);

        ActivityLog::create([
            'description' => "Stok {$product->name}: {$before} → {$after} ({$request->reason})",
            'color'       => $request->type === 'in' ? '#10b981' : '#f59e0b',
            'user_id'     => auth()->id(),
        ]);

        return back()->with('success', 'Stok berhasil disesuaikan.');
    }

    public function history()
    {
        $logs = StockLog::with(['product', 'user'])->latest()->paginate(30);
        return view('admin.stock.history', compact('logs'));
    }

    public function lowAlerts()
    {
        $products = Product::whereColumn('stock', '<=', 'min_stock')->with('category')->get();
        return view('admin.stock.alerts', compact('products'));
    }
}