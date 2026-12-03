<?php

namespace App\Http\Controllers;

use App\Models\Alamat;
use Illuminate\Http\Request;

class AlamatController extends Controller
{
    public function index(Request $request)
    {
        $daftarAlamat = Alamat::orderByDesc('id')->get();
        $alamatEdit = null;

        if ($request->filled('edit')) {
            $alamatEdit = Alamat::find($request->query('edit'));
        }

        return view('alamat.index', compact('daftarAlamat', 'alamatEdit'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:30',
        ]);

        Alamat::create($validated);

        return redirect()->route('alamat.index')
            ->with('pesan', 'Alamat berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:30',
        ]);

        $alamat = Alamat::findOrFail($id);
        $alamat->update($validated);

        return redirect()->route('alamat.index')
            ->with('pesan', 'Alamat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $alamat = Alamat::findOrFail($id);
        $alamat->delete();

        return redirect()->route('alamat.index')
            ->with('pesan', 'Alamat berhasil dihapus!');
    }
}
