@extends('admin.layouts.app')

@section('title', 'Data Pelanggan')

@section('page-title', 'Pelanggan')
@section('page-subtitle', 'Daftar semua pelanggan')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="card-title">Data Pelanggan</div>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
            + Tambah
        </a>
    </div>

    <div class="card-body">
        <div class="table-wrapper">
            <table class="data-table text-center align-middle w-100">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Kab/Kota</th>
                        <th>Provinsi</th>
                        <th>Alamat Lengkap</th>
                        <th>Total Order</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($customers as $customer)
                    <tr>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>
                            {{ $customer->phone ?? '-' }}
                        </td>

                        <td>
                            {{ $customer->city ?? '-' }}
                        </td>

                        <td>
                            {{ $customer->province ?? '-' }}
                        </td>
                        <td>
                            {{ $customer->address ?? '-' }}
                        </td>
                        <td>{{ $customer->orders_count }}</td>

                        <!-- ACTION -->
                        <td class="text-center align-middle">

                            <div class="d-flex justify-content-center gap-1">

                                <a href="{{ route('admin.customers.show', $customer->id) }}" class="btn btn-sm btn-info">
                                    Detail
                                </a>

                                {{--<a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-sm btn-warning">
                                    Update
                                </a>--}}

                                <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin hapus pelanggan ini?')" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $customers->links() }}
        </div>
    </div>
</div>

@endsection