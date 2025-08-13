<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AlumniApiController extends Controller
{
    public function index(Request $request)
    {
        $q = Alumni::with('fakultas')
            ->when($request->nama, fn($x)=>$x->where('nama','like','%'.$request->nama.'%'))
            ->get();

        return response()->json($q);
    }

    public function show($id)
    {
        $data = Alumni::with('fakultas')->findOrFail($id);
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'angkatan'    => 'required|string|min:4|max:10',
            'email'       => 'required|email|unique:alumni,email',
            'pekerjaan'   => 'nullable|string|max:255',
            'fakultas_id' => 'required|exists:fakultas,id',
        ]);

        $alumni = Alumni::create($validated);
        return response()->json($alumni, 201);
    }

    public function update(Request $request, $id)
    {
        $alumni = Alumni::findOrFail($id);

        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'angkatan'    => 'required|string|min:4|max:10',
            'email'       => 'required|email|unique:alumni,email,'.$alumni->id,
            'pekerjaan'   => 'nullable|string|max:255',
            'fakultas_id' => 'required|exists:fakultas,id',
        ]);

        $alumni->update($validated);
        return response()->json($alumni);
    }

    public function destroy($id)
    {
        Alumni::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}