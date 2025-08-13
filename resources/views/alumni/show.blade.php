@extends('layouts.app')
@section('title','Detail Alumni')
@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="mb-0">{{ $alumni->nama }}</h4>
        <p class="text-muted mb-3">{{ $alumni->fakultas->nama }} • Angkatan {{ $alumni->angkatan }}</p>
        <dl class="row">
            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $alumni->email }}</dd>
            <dt class="col-sm-3">Pekerjaan</dt>
            <dd class="col-sm-9">{{ $alumni->pekerjaan ?? '-' }}</dd>
            <dt class="col-sm-3">Dibuat</dt>
            <dd class="col-sm-9">{{ $alumni->created_at->format('d M Y') }}</dd>
        </dl>
        <a href="{{ route('alumni.edit',$alumni) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('alumni.index') }}" class="btn btn-light">Kembali</a>
    </div>
</div>
@endsection