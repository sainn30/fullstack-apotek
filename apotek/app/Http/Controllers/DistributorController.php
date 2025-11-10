<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use Illuminate\Http\Request;

class DistributorController extends Controller
{
    public function index()
    {
        return response()->json(Distributor::all());
    }


    public function store(Request $request)
    {
        $distributor = Distributor::create($request->all());
        return response()->json($distributor, 201);
    }


    public function show(string $id)
    {
        return response()->json(Distributor::findOrFail($id));
    }


    public function update(Request $request, string $id)
    {
        $distributor = Distributor::findOrFail($id);
        $distributor->update($request->all());
        return response()->json($distributor);
    }


    public function destroy(string $id)
    {
        Distributor::destroy($id);
        return response()->json(null, 204);
    }
}
