<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MerekResource;
use App\Models\Merek;
use Illuminate\Http\Request;

class MerekController extends Controller
{
    public function index()
    {
        return MerekResource::collection(Merek::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_merek' => 'required|max:255',
        ]);

        return new MerekResource(Merek::create($data));
    }

    public function show(Merek $merek)
    {
        return new MerekResource($merek);
    }

    public function update(Request $request, Merek $merek)
    {
        $data = $request->validate([
            'nama_merek' => 'required|max:255',
        ]);

        $merek->update($data);

        return new MerekResource($merek);
    }

    public function destroy(Merek $merek)
    {
        $merek->delete();

        return response()->noContent();
    }
}
