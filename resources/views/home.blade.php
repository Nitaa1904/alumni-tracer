@extends('layouts.app')
@section('title','Beranda')
@section('content')
<div class="p-5 bg-white rounded-4 shadow-sm">
    <h1 class="fw-bold">Empowering Alumni With The University Alumni Tracer</h1>
    <p class="text-muted">Lacak jejak karier alumni dan terhubung dengan CDC kampus.</p>
    <a href="{{ route('alumni.index') }}" class="btn btn-success">Kelola Data Alumni</a>
</div>
@endsection