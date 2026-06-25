<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;


class SettingsController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.settings.index', compact('categories'));
    }

    public function updateGeneral(Request $request)
{
    $request->validate([
        'store_name' => 'required|string|max:100',
        'store_email' => 'required|email',
        'store_phone' => 'nullable|string|max:20',
        'store_address' => 'nullable|string',
    ]);

    $user = auth()->user();

    $user->update([
        'name' => $request->store_name,
        'email' => $request->store_email,
        'phone' => $request->store_phone,
        'address' => $request->store_address,
    ]);

    return back()->with('success', 'Informasi berhasil diperbarui.');
}

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => ['required', 'confirmed', Password::defaults()],
        ]);

        if (! Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        auth()->user()->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password berhasil diubah.');
    }

    public function updateCategories(Request $request)
    {
        $request->validate([
            'categories'        => 'array',
            'categories.*.name' => 'required|string|max:100',
        ]);
        foreach ($request->categories as $catData) {


         // 🔥 BUAT SLUG DULU
        $slug = Str::slug($catData['name']);


            Category::updateOrCreate(

        ['slug' => $slug], // 🔥 ganti ini
        ['name' => $catData['name']]

            );
        }
        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    
}