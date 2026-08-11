@extends('layouts.app')

@section('title', 'Detail Alumni')

@section('content')
<div class="min-h-screen bg-gray-900 py-8">
    <div class="max-w-5xl mx-auto px-6">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-white">
                    Detail Alumni
                </h1>
                <p class="text-gray-400 mt-1">
                    Informasi lengkap alumni dan hasil tracer study.
                </p>
            </div>

            <a
                href="{{ route('alumni.index') }}"
                class="px-4 py-2.5 bg-gray-700 hover:bg-gray-600
                       text-white font-semibold rounded-lg transition">
                ← Kembali
            </a>
        </div>

        {{-- Data Alumni --}}
        <div class="bg-gray-800 border border-gray-700 rounded-xl overflow-hidden mb-6">

            <div class="px-6 py-4 border-b border-gray-700">
                <h2 class="text-lg font-semibold text-white">
                    Data Alumni
                </h2>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-gray-400 mb-1">Nama</p>
                    <p class="text-white font-semibold">
                        {{ $alumni->nama }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-400 mb-1">Email</p>
                    <p class="text-white">
                        {{ $alumni->email }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-400 mb-1">Fakultas</p>
                    <p class="text-white">
                        {{ $alumni->fakultas?->nama ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-400 mb-1">Angkatan</p>
                    <p class="text-white">
                        {{ $alumni->angkatan }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-400 mb-1">Pekerjaan</p>
                    <p class="text-white">
                        {{ $alumni->pekerjaan ?? '-' }}
                    </p>
                </div>

            </div>

        </div>

        {{-- Tracer Study --}}
        <div class="bg-gray-800 border border-gray-700 rounded-xl overflow-hidden mb-6">

            <div class="px-6 py-4 border-b border-gray-700">
                <h2 class="text-lg font-semibold text-white">
                    Tracer Study
                </h2>
                <p class="text-sm text-gray-400 mt-1">
                    Informasi kondisi alumni setelah lulus.
                </p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Status --}}
                <div>
                    <p class="text-sm text-gray-400 mb-2">
                        Status Setelah Lulus
                    </p>

                    @if($alumni->status === 'Bekerja')

                        <span class="inline-flex px-3 py-1 rounded-full
                                     text-sm font-medium
                                     bg-green-900 text-green-300">
                            Bekerja
                        </span>

                    @elseif($alumni->status === 'Wirausaha')

                        <span class="inline-flex px-3 py-1 rounded-full
                                     text-sm font-medium
                                     bg-blue-900 text-blue-300">
                            Wirausaha
                        </span>

                    @elseif($alumni->status === 'Melanjutkan Studi')

                        <span class="inline-flex px-3 py-1 rounded-full
                                     text-sm font-medium
                                     bg-purple-900 text-purple-300">
                            Melanjutkan Studi
                        </span>

                    @else

                        <span class="inline-flex px-3 py-1 rounded-full
                                     text-sm font-medium
                                     bg-gray-700 text-gray-300">
                            Belum Bekerja
                        </span>

                    @endif
                </div>

                {{-- Perusahaan --}}
                <div>
                    <p class="text-sm text-gray-400 mb-1">
                        Perusahaan / Institusi
                    </p>

                    <p class="text-white">
                        {{ $alumni->perusahaan ?? '-' }}
                    </p>
                </div>

                {{-- Jabatan --}}
                <div>
                    <p class="text-sm text-gray-400 mb-1">
                        Jabatan
                    </p>

                    <p class="text-white">
                        {{ $alumni->jabatan ?? '-' }}
                    </p>
                </div>

                {{-- Bidang --}}
                <div>
                    <p class="text-sm text-gray-400 mb-1">
                        Bidang Pekerjaan
                    </p>

                    <p class="text-white">
                        {{ $alumni->bidang_pekerjaan ?? '-' }}
                    </p>
                </div>

            </div>

        </div>

        {{-- Actions --}}
        <div class="flex justify-end gap-3">

            <a
                href="{{ route('alumni.edit', $alumni) }}" class="btn btn-warning">Edit
            </a>

            <a
                href="{{ route('alumni.index') }}"
                class="px-5 py-2.5 bg-gray-700 hover:bg-gray-600
                       text-white font-semibold rounded-lg transition">
                Kembali
            </a>

        </div>

    </div>
</div>
@endsection