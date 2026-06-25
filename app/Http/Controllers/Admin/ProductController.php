<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Product, Category, StockLog, ActivityLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }
        if ($cat = $request->input('category_id'))   $query->where('category_id', $cat);
        if ($stock = $request->input('stock_filter')) {
            match ($stock) {
                'low'  => $query->whereColumn('stock', '<=', 'min_stock'),
                'ok'   => $query->whereColumn('stock', '>', 'min_stock'),
                default => null,
            };
        }

        $products   = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'sku'           => 'required|unique:products,sku|max:50',
            'category_id'   => 'required|exists:categories,id',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'min_stock'     => 'required|integer|min:0',
            'origin'        => 'nullable|string|max:100',
            'breed'         => 'nullable|string|max:100',
            'motility'      => 'nullable|numeric|min:0|max:100',
            'concentration' => 'nullable|numeric|min:0',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'     => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $data['is_active'] = $request->boolean('is_active', true);
        $product = Product::create($data);

        ActivityLog::create([
            'description' => "Produk baru ditambahkan: {$product->name}",
            'color'       => '#8b5cf6',
            'user_id'     => auth()->id(),
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        $product->load('category', 'orders.user', 'stockLogs');
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.create', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'sku'           => 'required|unique:products,sku,' . $product->id . '|max:50',
            'category_id'   => 'required|exists:categories,id',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'min_stock'     => 'required|integer|min:0',
            'origin'        => 'nullable|string|max:100',
            'breed'         => 'nullable|string|max:100',
            'motility'      => 'nullable|numeric|min:0|max:100',
            'concentration' => 'nullable|numeric|min:0',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'     => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $data['is_active'] = $request->boolean('is_active', true);
        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();
        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'stock'  => 'required|integer|min:0',
            'reason' => 'nullable|string|max:255',
        ]);

        $before = $product->stock;
        $after  = $request->stock;

        StockLog::create([
            'product_id'      => $product->id,
            'user_id'         => auth()->id(),
            'type'            => 'adjustment',
            'quantity_before' => $before,
            'quantity_change' => $after - $before,
            'quantity_after'  => $after,
            'reason'          => $request->reason ?? 'Penyesuaian manual',
        ]);

        $product->update(['stock' => $after]);

        ActivityLog::create([
            'description' => "Stok {$product->name} diperbarui: {$before} → {$after}",
            'color'       => '#3b82f6',
            'user_id'     => auth()->id(),
        ]);

        return back()->with('success', 'Stok berhasil diperbarui.');
    }
}