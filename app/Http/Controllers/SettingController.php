<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $taxRate = Setting::get('tax_rate', '11');
        $taxEnabled = Setting::get('tax_enabled', '1') === '1';

        return view('settings.index', compact('taxRate', 'taxEnabled'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'tax_rate' => 'required|numeric|min:0|max:100',
        ]);

        Setting::set('tax_rate', $request->tax_rate);
        Setting::set('tax_enabled', $request->has('tax_enabled') ? '1' : '0');

        \App\Helpers\LogHelper::write('settings_change', 'settings', null, 'Mengubah tarif PPN menjadi ' . $request->tax_rate . '% (Status aktif: ' . ($request->has('tax_enabled') ? 'Ya' : 'Tidak') . ')');

        return redirect()->route('settings.index')->with('success', 'Pengaturan pajak berhasil diperbarui!');
    }
}
