@extends('layouts.app')

@section('title', 'Data Alumni')

@section('content')
<div class="min-h-screen bg-gray-900 py-8">
    <div class="max-w-7xl mx-auto px-6">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-white">
                    Data Alumni
                </h1>
                <p class="text-gray-400 mt-1">
                    Kelola data alumni dan informasi tracer study.
                </p>
            </div>

            <a href="{{ route('alumni.create') }}" class="inline-flex items-center justify-center px-4 py-2.5
                      bg-indigo-600 hover:bg-indigo-700 text-white
                      font-semibold rounded-lg transition">
                + Tambah Alumni
            </a>
        </div>

        {{-- Filter --}}
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-5 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Cari Nama
                    </label>

                    <input type="text" name="nama" value="{{ request('nama') }}" placeholder="Cari nama alumni..."
                        class="w-full rounded-lg bg-gray-900 border border-gray-600
                               text-white placeholder-gray-500
                               focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Fakultas
                    </label>

                    <select name="fakultas_id" class="w-full rounded-lg bg-gray-900 border border-gray-600
                               text-white focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5">

                        <option value="">Semua Fakultas</option>

                        @foreach($fakultas as $f)
                        <option value="{{ $f->id }}" @selected(request('fakultas_id')==$f->id)>
                            {{ $f->nama }}
                        </option>
                        @endforeach

                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700
                               text-white font-semibold rounded-lg transition">
                        Filter
                    </button>

                    <a href="{{ route('alumni.index') }}" class="px-5 py-2.5 bg-gray-700 hover:bg-gray-600
                               text-white font-semibold rounded-lg transition">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- Table --}}
        <div class="bg-gray-800 border border-gray-700 rounded-xl overflow-hidden">

            <div class="px-6 py-4 border-b border-gray-700">
                <h2 class="text-lg font-semibold text-white">
                    Daftar Alumni
                </h2>

                <p class="text-sm text-gray-400 mt-1">
                    Total data: {{ $q->total() }} alumni
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-900 text-gray-300">
                        <tr>
                            <th class="px-6 py-4 font-semibold">#</th>
                            <th class="px-6 py-4 font-semibold">Nama</th>
                            <th class="px-6 py-4 font-semibold">Angkatan</th>
                            <th class="px-6 py-4 font-semibold">Fakultas</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold">Perusahaan</th>
                            <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-700">

                        @forelse($q as $i => $row)

                        <tr class="hover:bg-gray-700/50 transition">

                            <td class="px-6 py-4 text-gray-400">
                                {{ $q->firstItem() + $i }}
                            </td>

                            <td class="px-6 py-4">
                                <div>
                                    <a href="{{ route('alumni.show', $row) }}"
                                        class="font-semibold text-white hover:text-indigo-400 transition">
                                        {{ $row->nama }}
                                    </a>

                                    <p class="text-sm text-gray-400 mt-1">
                                        {{ $row->email }}
                                    </p>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-gray-300">
                                {{ $row->angkatan }}
                            </td>

                            <td class="px-6 py-4 text-gray-300">
                                {{ $row->fakultas?->nama ?? '-' }}
                            </td>

                            <td class="px-6 py-4">

                                @if($row->status === 'Bekerja')
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium
                                                     bg-green-900 text-green-300">
                                    Bekerja
                                </span>

                                @elseif($row->status === 'Wirausaha')
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium
                                                     bg-blue-900 text-blue-300">
                                    Wirausaha
                                </span>

                                @elseif($row->status === 'Melanjutkan Studi')
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium
                                                     bg-purple-900 text-purple-300">
                                    Melanjutkan Studi
                                </span>

                                @else
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium
                                                     bg-gray-700 text-gray-300">
                                    Belum Bekerja
                                </span>
                                @endif

                            </td>

                            <td class="px-6 py-4 text-gray-300">
                                {{ $row->perusahaan ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">

                                    <a href="{{ route('alumni.show', $row) }}" class="px-3 py-1.5 text-sm font-medium
                                                   text-indigo-400 hover:text-indigo-300
                                                   border border-indigo-500 rounded-lg">
                                        Detail
                                    </a>

                                    <a href="{{ route('alumni.edit', $row) }}" class="px-3 py-1.5 text-sm font-medium
                                                   text-yellow-400 hover:text-yellow-300
                                                   border border-yellow-500 rounded-lg">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('alumni.destroy', $row) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus data alumni ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="px-3 py-1.5 text-sm font-medium
                                                       text-red-400 hover:text-red-300
                                                       border border-red-500 rounded-lg">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">

                                <div class="text-gray-400">
                                    <p class="text-lg font-medium">
                                        Belum ada data alumni
                                    </p>

                                    <p class="text-sm mt-1">
                                        Silakan tambahkan data alumni terlebih dahulu.
                                    </p>
                                </div>

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if($q->hasPages())
            <div class="px-6 py-4 border-t border-gray-700">
                {{ $q->appends(request()->query())->links() }}
            </div>
            @endif

        </div>

    </div>
</div>
@endsection