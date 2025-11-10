<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function index()
    {
        return response()->json(Kasir::all());
    }


    public function store(Request $request)
    {
        $Kasir = Kasir::create($request->all());
        return response()->json($Kasir, 201);
    }


    public function show(string $id)
    {
        return response()->json(Kasir::findOrFail($id));
    }


    public function update(Request $request, string $id)
    {
        $Kasir = Kasir::findOrFail($id);
        $Kasir->update($request->all());
        return response()->json($Kasir);
    }


    public function destroy(string $id)
    {
        Kasir::destroy($id);
        return response()->json(null, 204);
    }
}
