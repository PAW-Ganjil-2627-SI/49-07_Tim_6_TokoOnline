<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::orderByDesc('id')->get();

        return view('voucher.index', compact('vouchers'));
    }

    public function create()
    {
        return view('voucher.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_voucher' => 'required|string|max:100',
            'jenis_diskon' => 'required|in:persen,nominal',
            'nilai_diskon' => 'required|numeric|min:0',
            'syarat_min_belanja' => 'required|numeric|min:0',
        ]);

        Voucher::create($validated);

        return redirect()->route('voucher.index')
            ->with('pesan', 'Voucher berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $voucher = Voucher::findOrFail($id);

        return view('voucher.edit', compact('voucher'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'kode_voucher' => 'required|string|max:100',
            'jenis_diskon' => 'required|in:persen,nominal',
            'nilai_diskon' => 'required|numeric|min:0',
            'syarat_min_belanja' => 'required|numeric|min:0',
        ]);

        $voucher = Voucher::findOrFail($id);
        $voucher->update($validated);

        return redirect()->route('voucher.index')
            ->with('pesan', 'Voucher berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $voucher = Voucher::findOrFail($id);
        $voucher->delete();

        return redirect()->route('voucher.index')
            ->with('pesan', 'Voucher berhasil dihapus!');
    }
}
