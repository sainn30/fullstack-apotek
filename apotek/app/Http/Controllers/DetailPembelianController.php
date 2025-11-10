<?php

namespace App\Http\Controllers;

use App\Models\DetailPembelian;
use Illuminate\Http\Request;

class DetailPembelianController extends Controller
{

    public function index()
    {
        return response()->json(DetailPembelian::all());
    }


    public function store(Request $request)
    {
        $detail_pembelian = DetailPembelian::create($request->all());
        return response()->json($detail_pembelian, 201);
    }


    public function show(string $id)
    {
        return response()->json(DetailPembelian::findOrFail($id));
    }


    public function update(Request $request, string $id)
    {
        $detail_pembelian = DetailPembelian::findOrFail($id);
        $detail_pembelian->update($request->all());
        return response()->json($detail_pembelian);
    }


    public function destroy(string $id)
    {
        DetailPembelian::destroy($id);
        return response()->json(null, 204);
    }
}
