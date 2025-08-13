@extends('layouts.app')
@section('title','Data Alumni')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Alumni</h3>
    <a class="btn btn-primary" href="{{ route('alumni.create') }}">+ Tambah Alumni</a>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4">
        <input type="text" class="form-control" name="nama" value="{{ request('nama') }}" placeholder="Cari nama...">
    </div>
    <div class="col-md-4">
        <select name="fakultas_id" class="form-select">
            <option value="">Semua Fakultas</option>
            @foreach($fakultas as $f)
            <option value="{{ $f->id }}" @selected(request('fakultas_id')==$f->id)>{{ $f->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <button class="btn btn-outline-secondary">Filter</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Angkatan</th>
                    <th>Email</th>
                    <th>Fakultas</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($q as $i => $row)
                <tr>
                    <td>{{ $q->firstItem()+$i }}</td>
                    <td><a href="{{ route('alumni.show',$row) }}">{{ $row->nama }}</a></td>
                    <td>{{ $row->angkatan }}</td>
                    <td>{{ $row->email }}</td>
                    <td>{{ $row->fakultas->nama }}</td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-warning" href="{{ route('alumni.edit',$row) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('alumni.destroy',$row) }}">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Hapus data?')"
                                class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $q->links() }}</div>
@endsection