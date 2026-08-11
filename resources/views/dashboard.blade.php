@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">
            Dashboard Alumni Tracer
        </h1>

        <p class="mt-2 text-gray-400">
            Halo, {{ auth()->user()->name }} 👋
            Berikut ringkasan kondisi alumni setelah lulus.
        </p>
    </div>

    {{-- Total Alumni --}}
    <div class="bg-gray-800 border border-gray-700 rounded-xl p-6 mb-5">
        <p class="text-gray-400 text-sm">Total Alumni</p>

        <div class="flex items-end gap-2 mt-2">
            <h2 class="text-4xl font-bold text-white">
                {{ $totalAlumni }}
            </h2>

            <span class="text-gray-400 mb-1">
                alumni
            </span>
        </div>
    </div>

    {{-- Statistik Status --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        {{-- Bekerja --}}
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">

            <div class="flex justify-between items-center mb-3">
                <div>
                    <p class="text-gray-400 text-sm">Bekerja</p>

                    <h2 class="text-3xl font-bold text-green-400 mt-1">
                        {{ $bekerja }}
                    </h2>
                </div>

                <span class="text-green-400 font-semibold">
                    {{ $persentaseBekerja }}%
                </span>
            </div>

            <div class="w-full bg-gray-700 rounded-full h-2">
                <div
                    class="bg-green-500 h-2 rounded-full"
                    style="width: {{ $persentaseBekerja }}%"
                ></div>
            </div>

        </div>

        {{-- Wirausaha --}}
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">

            <div class="flex justify-between items-center mb-3">
                <div>
                    <p class="text-gray-400 text-sm">Wirausaha</p>

                    <h2 class="text-3xl font-bold text-yellow-400 mt-1">
                        {{ $wirausaha }}
                    </h2>
                </div>

                <span class="text-yellow-400 font-semibold">
                    {{ $persentaseWirausaha }}%
                </span>
            </div>

            <div class="w-full bg-gray-700 rounded-full h-2">
                <div
                    class="bg-yellow-500 h-2 rounded-full"
                    style="width: {{ $persentaseWirausaha }}%"
                ></div>
            </div>

        </div>

        {{-- Melanjutkan Studi --}}
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">

            <div class="flex justify-between items-center mb-3">
                <div>
                    <p class="text-gray-400 text-sm">
                        Melanjutkan Studi
                    </p>

                    <h2 class="text-3xl font-bold text-blue-400 mt-1">
                        {{ $melanjutkanStudi }}
                    </h2>
                </div>

                <span class="text-blue-400 font-semibold">
                    {{ $persentaseStudi }}%
                </span>
            </div>

            <div class="w-full bg-gray-700 rounded-full h-2">
                <div
                    class="bg-blue-500 h-2 rounded-full"
                    style="width: {{ $persentaseStudi }}%"
                ></div>
            </div>

        </div>

        {{-- Belum Bekerja --}}
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-6">

            <div class="flex justify-between items-center mb-3">
                <div>
                    <p class="text-gray-400 text-sm">
                        Belum Bekerja
                    </p>

                    <h2 class="text-3xl font-bold text-red-400 mt-1">
                        {{ $belumBekerja }}
                    </h2>
                </div>

                <span class="text-red-400 font-semibold">
                    {{ $persentaseBelumBekerja }}%
                </span>
            </div>

            <div class="w-full bg-gray-700 rounded-full h-2">
                <div
                    class="bg-red-500 h-2 rounded-full"
                    style="width: {{ $persentaseBelumBekerja }}%"
                ></div>
            </div>

        </div>

    </div>

    {{-- Akses Cepat --}}
    <div class="mt-6 bg-gray-800 border border-gray-700 rounded-xl p-6">

        <h2 class="text-xl font-semibold text-white">
            Akses Cepat
        </h2>

        <p class="text-gray-400 mt-1 mb-5">
            Kelola data alumni dan lihat hasil tracer study.
        </p>

        <div class="flex flex-wrap gap-3">

            <a
                href="{{ route('alumni.create') }}"
                class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition"
            >
                + Tambah Alumni
            </a>

            <a
                href="{{ route('alumni.index') }}"
                class="px-5 py-3 bg-gray-700 hover:bg-gray-600 text-white font-medium rounded-lg transition"
            >
                Data Alumni
            </a>

            <a
                href="{{ route('tracer.index') }}"
                class="px-5 py-3 bg-gray-700 hover:bg-gray-600 text-white font-medium rounded-lg transition"
            >
                Tracer Study
            </a>

        </div>

    </div>

</div>

@endsection