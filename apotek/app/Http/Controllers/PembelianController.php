<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use Illuminate\Http\Request;

class PembelianController extends Controller
{
    public function index()
    {
        return response()->json(Pembelian::all());
    }


    public function store(Request $request)
    {
        $Pembelian = Pembelian::create($request->all());
        return response()->json($Pembelian, 201);
    }


    public function show(string $id)
    {
        return response()->json(Pembelian::findOrFail($id));
    }


    public function update(Request $request, string $id)
    {
        $Pembelian = Pembelian::findOrFail($id);
        $Pembelian->update($request->all());
        return response()->json($Pembelian);
    }


    public function destroy(string $id)
    {
        Pembelian::destroy($id);
        return response()->json(null, 204);
    }
}
