<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use Illuminate\Http\Request;

class DetailPenjualanController extends Controller
{
    public function index()
    {
        return response()->json(DetailPenjualan::all());
    }


    public function store(Request $request)
    {
        $detail_penjualan = DetailPenjualan::create($request->all());
        return response()->json($detail_penjualan, 201);
    }


    public function show(string $id)
    {
        return response()->json(DetailPenjualan::findOrFail($id));
    }


    public function update(Request $request, string $id)
    {
        $detail_penjualan = DetailPenjualan::findOrFail($id);
        $detail_penjualan->update($request->all());
        return response()->json($detail_penjualan);
    }


    public function destroy(string $id)
    {
        DetailPenjualan::destroy($id);
        return response()->json(null, 204);
    }
}
