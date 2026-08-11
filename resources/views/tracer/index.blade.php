@extends('layouts.app')

@section('title', 'Tracer Study')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white">Tracer Study</h1>
        <p class="mt-2 text-gray-400">
            Ringkasan data kondisi alumni setelah lulus.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">

        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
            <p class="text-gray-400">Total Alumni</p>
            <p class="text-3xl font-bold text-white mt-2">{{ $total }}</p>
        </div>

        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
            <p class="text-gray-400">Bekerja</p>
            <p class="text-3xl font-bold text-green-400 mt-2">{{ $bekerja }}</p>
        </div>

        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
            <p class="text-gray-400">Wirausaha</p>
            <p class="text-3xl font-bold text-yellow-400 mt-2">{{ $wirausaha }}</p>
        </div>

        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">
            <p class="text-gray-400">Melanjutkan Studi</p>
            <p class="text-3xl font-bold text-blue-400 mt-2">{{ $studi }}</p>
        </div>

    </div>

    <div class="bg-gray-800 border border-gray-700 rounded-xl p-6 mb-6">
        <p class="text-gray-400">Belum Bekerja</p>
        <p class="text-3xl font-bold text-red-400 mt-2">{{ $belumBekerja }}</p>
    </div>

    {{-- Filter --}}
    <div class="bg-gray-800 border border-gray-700 rounded-xl p-6 mb-6">

        <form method="GET" action="{{ route('tracer.index') }}">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div>
                    <label class="block text-sm text-gray-300 mb-2">
                        Cari Nama
                    </label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ request('nama') }}"
                        placeholder="Cari nama alumni..."
                        class="w-full rounded-lg bg-gray-900 border-gray-600 text-white"
                    >
                </div>

                <div>
                    <label class="block text-sm text-gray-300 mb-2">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full rounded-lg bg-gray-900 border-gray-600 text-white"
                    >
                        <option value="">Semua Status</option>

                        <option value="Bekerja"
                            @selected(request('status') === 'Bekerja')>
                            Bekerja
                        </option>

                        <option value="Wirausaha"
                            @selected(request('status') === 'Wirausaha')>
                            Wirausaha
                        </option>

                        <option value="Melanjutkan Studi"
                            @selected(request('status') === 'Melanjutkan Studi')>
                            Melanjutkan Studi
                        </option>

                        <option value="Belum Bekerja"
                            @selected(request('status') === 'Belum Bekerja')>
                            Belum Bekerja
                        </option>
                    </select>
                </div>

                <div class="flex items-end gap-2">

    <button
        type="submit"
        class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700"
    >
        Filter
    </button>

    <a
        href="{{ route('tracer.index') }}"
        class="px-5 py-2.5 rounded-lg bg-gray-700 text-white font-medium hover:bg-gray-600"
    >
        Reset
    </a>

    <a
        href="{{ route('tracer.export', request()->query()) }}"
        class="px-5 py-2.5 rounded-lg bg-green-600 text-white font-medium hover:bg-green-700"
    >
        Export CSV
    </a>

</div>

            </div>

        </form>

    </div>

    {{-- Tabel --}}
    <div class="bg-gray-800 border border-gray-700 rounded-xl overflow-hidden">

        <div class="p-6 border-b border-gray-700">
            <h2 class="text-xl font-bold text-white">
                Data Tracer Study
            </h2>

            <p class="text-gray-400 mt-1">
                Data alumni berdasarkan status setelah lulus.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-900">
                    <tr class="text-left text-gray-300">
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Nama</th>
                        <th class="px-5 py-4">Angkatan</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Perusahaan / Institusi</th>
                        <th class="px-5 py-4">Jabatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-700">

                    @forelse($alumni as $i => $row)

                    <tr class="text-gray-200">

                        <td class="px-5 py-4">
                            {{ $i + 1 }}
                        </td>

                        <td class="px-5 py-4 font-medium">
                            {{ $row->nama }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $row->angkatan }}
                        </td>

                        <td class="px-5 py-4">

                            @if($row->status === 'Bekerja')
                                <span class="px-3 py-1 rounded-full text-xs bg-green-900 text-green-300">
                                    Bekerja
                                </span>

                            @elseif($row->status === 'Wirausaha')
                                <span class="px-3 py-1 rounded-full text-xs bg-yellow-900 text-yellow-300">
                                    Wirausaha
                                </span>

                            @elseif($row->status === 'Melanjutkan Studi')
                                <span class="px-3 py-1 rounded-full text-xs bg-blue-900 text-blue-300">
                                    Melanjutkan Studi
                                </span>

                            @else
                                <span class="px-3 py-1 rounded-full text-xs bg-red-900 text-red-300">
                                    Belum Bekerja
                                </span>
                            @endif

                        </td>

                        <td class="px-5 py-4">
                            {{ $row->perusahaan ?? '-' }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $row->jabatan ?? '-' }}
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-gray-400">
                            Data alumni tidak ditemukan.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection