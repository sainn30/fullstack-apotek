<?php

namespace App\Http\Controllers;

use App\Models\LogStok;
use Illuminate\Http\Request;

class LogStokController extends Controller
{
    public function index()
    {
        return response()->json(LogStok::all());
    }


    public function store(Request $request)
    {
        $LogStok = LogStok::create($request->all());
        return response()->json($LogStok, 201);
    }


    public function show(string $id)
    {
        return response()->json(LogStok::findOrFail($id));
    }


    public function update(Request $request, string $id)
    {
        $LogStok = LogStok::findOrFail($id);
        $LogStok->update($request->all());
        return response()->json($LogStok);
    }


    public function destroy(string $id)
    {
        LogStok::destroy($id);
        return response()->json(null, 204);
    }
}
