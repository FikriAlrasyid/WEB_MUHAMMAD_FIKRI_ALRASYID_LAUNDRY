<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\UniqueConstraintViolationException;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('name', 'asc')->paginate(10);
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:services,name',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'duration_value' => 'required|integer|min:1',
            'duration_unit' => 'required|string|in:hours,days',
        ]);

        try {
            $service = Service::create($request->all());
            \App\Helpers\LogHelper::write('create', 'services', $service->id, 'Menambahkan layanan baru: ' . $service->name . ' (' . $service->duration_value . ' ' . $service->duration_unit . ')');
            return redirect()->route('services.index')->with('success', 'Layanan berhasil ditambahkan!');
        } catch (UniqueConstraintViolationException $e) {
            return redirect()->back()->withInput()->with('error', 'Layanan dengan nama tersebut sudah ada.');
        }
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('services')->ignore($service->id),
            ],
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'duration_value' => 'required|integer|min:1',
            'duration_unit' => 'required|string|in:hours,days',
        ]);

        try {
            $service->update($request->all());
            \App\Helpers\LogHelper::write('update', 'services', $service->id, 'Memperbarui layanan: ' . $service->name . ' (' . $service->duration_value . ' ' . $service->duration_unit . ')');
            return redirect()->route('services.index')->with('success', 'Layanan berhasil diperbarui!');
        } catch (UniqueConstraintViolationException $e) {
            return redirect()->back()->withInput()->with('error', 'Nama layanan sudah digunakan oleh layanan lain.');
        }
    }

    public function destroy(Service $service)
    {
        if ($service->transactionDetails()->exists()) {
            return redirect()->route('services.index')->with('error', 'Layanan tidak dapat dihapus karena sedang digunakan dalam transaksi.');
        }

        $srvName = $service->name;
        $srvId = $service->id;
        $service->delete();
        \App\Helpers\LogHelper::write('delete', 'services', $srvId, 'Menghapus layanan: ' . $srvName);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil dihapus!');
    }
}
