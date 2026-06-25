<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
//use App\Models\Customer;


class UserController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'user')
        ->withCount('orders')
        ->latest()
        ->paginate(20);

    return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
           'name'         => 'required|string|max:255',
            'email'        => 'nullable|email|unique:users,email',
            'phone'        => 'nullable|string|max:20',
            'address'      => 'nullable|string',
            'city'         => 'nullable|string|max:100',
            'province'     => 'nullable|string|max:100',
            'type'         => 'required|in:individual,company,cooperative',
            'company_name' => 'nullable|string|max:255',
            //'npwp'         => 'nullable|string|max:30',
            'notes'        => 'nullable|string',
        ]);
        $data['role'] = 'user';

        User::create($data);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(User $customer) //racepe (Customer $customer)
    {
        $customer->load('orders.product');
        return view('admin.customers.show', [ 
            'customer' => $customer
        ]);
    }


    public function edit(User $customer) //racepe (Customer $customer)
    {
        return view('admin.customers.create', compact('customer'));
    }

    public function update(Request $request, User $customer) //racepe (Customer $customer)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'nullable|email|unique:users,email,' . $customer->id,
            'phone'        => 'nullable|string|max:20',
            'address'      => 'nullable|string',
            'city'         => 'nullable|string|max:100',
            'province'     => 'nullable|string|max:100',
            'type'         => 'required|in:individual,company,cooperative',
            'company_name' => 'nullable|string|max:255',
            //'npwp'         => 'nullable|string|max:30',
            'notes'        => 'nullable|string',
        ]);
        
        $customer->update($data);
        return redirect()->route('admin.customers.index')
            ->with('success', 'Data pelanggan diperbarui.');
    }

    public function destroy(User $customer) //racepe (Customer $customer)
    {
        $customer->delete();
        return redirect()->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }

    public function orders(User $customer) //racepe (Customer $customer)
    {
        $orders = $customer->orders()->with('product')->latest()->paginate(15);
        return view('admin.customers.orders', compact('customer', 'orders'));
    }
}