<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        return response()->json(Obat::all());
    }


    public function store(Request $request)
    {
        $Obat = Obat::create($request->all());
        return response()->json($Obat, 201);
    }


    public function show(string $id)
    {
        return response()->json(Obat::findOrFail($id));
    }


    public function update(Request $request, string $id)
    {
        $Obat = Obat::findOrFail($id);
        $Obat->update($request->all());
        return response()->json($Obat);
    }


    public function destroy(string $id)
    {
        Obat::destroy($id);
        return response()->json(null, 204);
    }
}
