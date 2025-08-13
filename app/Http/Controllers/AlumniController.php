<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlumniRequest;
use App\Http\Requests\UpdateAlumniRequest;
use App\Models\Alumni;
use App\Models\Fakultas;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    // proteksi login untuk semua aksi
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $q = Alumni::with('fakultas')
            ->when($request->nama, fn($x)=>$x->where('nama','like','%'.$request->nama.'%'))
            ->when($request->fakultas_id, fn($x)=>$x->where('fakultas_id',$request->fakultas_id))
            ->latest()->paginate(10)->withQueryString();

        $fakultas = Fakultas::orderBy('nama')->get();

        return view('alumni.index', compact('q','fakultas'));
    }

    public function create()
    {
        $fakultas = Fakultas::orderBy('nama')->get();
        return view('alumni.create', compact('fakultas'));
    }
    public function store(StoreAlumniRequest $request)
    {
        Alumni::create($request->validated());
        return redirect()->route('alumni.index')->with('success','Alumni berhasil ditambahkan');
    }

    public function show(Alumni $alumni)
    {
        $alumni->load('fakultas');
        return view('alumni.show', compact('alumni'));
    }

    public function edit(Alumni $alumni)
    {
        $fakultas = Fakultas::orderBy('nama')->get();
        return view('alumni.edit', compact('alumni','fakultas'));
    }

    public function update(UpdateAlumniRequest $request, Alumni $alumni)
    {
        $alumni->update($request->validated());
        return redirect()->route('alumni.index')->with('success','Alumni berhasil diperbarui');
    }
    public function destroy(Alumni $alumni)
    {
        $alumni->delete();
        return back()->with('success','Alumni berhasil dihapus');
    }

}