@extends('layouts.app')
@section('title','Tambah Alumni')
@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="mb-3">Tambah Alumni</h5>
        <form method="POST" action="{{ route('alumni.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input name="nama" class="form-control" value="{{ old('nama') }}">
                    @error('nama')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Angkatan</label>
                    <input name="angkatan" class="form-control" value="{{ old('angkatan') }}" placeholder="2021">
                    @error('angkatan')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input name="email" type="email" class="form-control" value="{{ old('email') }}">
                    @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Pekerjaan (opsional)</label>
                    <input name="pekerjaan" class="form-control" value="{{ old('pekerjaan') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Fakultas</label>
                    <select name="fakultas_id" class="form-select">
                        <option value="">-- pilih fakultas --</option>
                        @foreach($fakultas as $f)
                        <option value="{{ $f->id }}" @selected(old('fakultas_id')==$f->id)>{{ $f->nama }}</option>
                        @endforeach
                    </select>
                    @error('fakultas_id')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mt-3">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('alumni.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection