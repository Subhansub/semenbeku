<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Anda bukan administrator.');
        }

        // Inject sidebar counters ke semua admin views
        $pendingOrders = \App\Models\Order::where('status', 'pending')->count();
        $lowStock      = \App\Models\Product::where('stock', '<', 100)->count();
        $notifications = $pendingOrders + $lowStock;
        $productCount  = \App\Models\Product::where('is_active', true)->count();

        view()->share(compact('pendingOrders', 'lowStock', 'notifications', 'productCount'));

        return $next($request);
    }
}