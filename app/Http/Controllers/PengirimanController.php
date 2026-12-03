<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use Illuminate\Http\Request;

class PengirimanController extends Controller
{
    public function index()
    {
        $pengiriman = Pengiriman::all();

        return view('pengiriman.index', compact('pengiriman'));
    }

    public function create()
    {
        return view('pengiriman.layanan');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kurir' => 'required|string|max:255',
            'layanan' => 'required|in:reguler,express',
            'zona' => 'required|in:jabodetabek,jawa-barat,jawa-tengah,jawa-timur,nasional',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Pengiriman::create($data);

        return redirect()->route('pengiriman.create')
            ->with('pesan', 'Data ekspedisi berhasil disimpan!');
    }

    public function edit($id)
    {
        $pengiriman = Pengiriman::findOrFail($id);

        return view('pengiriman.edit', compact('pengiriman'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'kurir' => 'required|string|max:255',
            'layanan' => 'required|in:reguler,express',
            'zona' => 'required|in:jabodetabek,jawa-barat,jawa-tengah,jawa-timur,nasional',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $pengiriman = Pengiriman::findOrFail($id);
        $pengiriman->update($data);

        return redirect()->route('pengiriman.index')
            ->with('pesan', 'Data ekspedisi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pengiriman = Pengiriman::findOrFail($id);
        $pengiriman->delete();

        return redirect()->route('pengiriman.index')
            ->with('pesan', 'Data ekspedisi berhasil dihapus!');
    }
}
