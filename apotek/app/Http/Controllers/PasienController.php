<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        return response()->json(Pasien::all());
    }


    public function store(Request $request)
    {
        $Pasien = Pasien::create($request->all());
        return response()->json($Pasien, 201);
    }


    public function show(string $id)
    {
        return response()->json(Pasien::findOrFail($id));
    }


    public function update(Request $request, string $id)
    {
        $Pasien = Pasien::findOrFail($id);
        $Pasien->update($request->all());
        return response()->json($Pasien);
    }


    public function destroy(string $id)
    {
        Pasien::destroy($id);
        return response()->json(null, 204);
    }
}
