<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\UniqueConstraintViolationException;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('created_at', 'desc')->paginate(10);
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255|unique:customers,name',
            'phone'   => 'required|string|max:20|unique:customers,phone',
            'address' => 'required|string',
        ]);

        try {
            $customer = Customer::create($request->only('name', 'phone', 'address'));
            \App\Helpers\LogHelper::write('create', 'customers', $customer->id, 'Menambahkan pelanggan baru: ' . $customer->name);
            return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan!');
        } catch (UniqueConstraintViolationException $e) {
            return redirect()->back()->withInput()->with('error', 'Pelanggan dengan nama atau nomor telepon tersebut sudah terdaftar dalam sistem.');
        }
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('customers')->ignore($customer->id),
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('customers')->ignore($customer->id),
            ],
            'address' => 'required|string',
        ]);

        try {
            $customer->update($request->only('name', 'phone', 'address'));
            \App\Helpers\LogHelper::write('update', 'customers', $customer->id, 'Memperbarui pelanggan: ' . $customer->name);
            return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil diperbarui!');
        } catch (UniqueConstraintViolationException $e) {
            return redirect()->back()->withInput()->with('error', 'Nama atau nomor telepon sudah digunakan oleh pelanggan lain.');
        }
    }

    public function destroy(Customer $customer)
    {
        if ($customer->transactions()->exists()) {
            return redirect()->route('customers.index')->with('error', 'Pelanggan tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        $custName = $customer->name;
        $custId   = $customer->id;
        $customer->delete();
        \App\Helpers\LogHelper::write('delete', 'customers', $custId, 'Menghapus pelanggan: ' . $custName);

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil dihapus!');
    }
}
