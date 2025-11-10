<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        return response()->json(Penjualan::all());
    }


    public function store(Request $request)
    {
        $Penjualan = Penjualan::create($request->all());
        return response()->json($Penjualan, 201);
    }


    public function show(string $id)
    {
        return response()->json(Penjualan::findOrFail($id));
    }


    public function update(Request $request, string $id)
    {
        $Penjualan = Penjualan::findOrFail($id);
        $Penjualan->update($request->all());
        return response()->json($Penjualan);
    }


    public function destroy(string $id)
    {
        Penjualan::destroy($id);
        return response()->json(null, 204);
    }
}
