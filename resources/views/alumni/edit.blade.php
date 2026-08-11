@extends('layouts.app')

@section('title', 'Edit Alumni')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-8">

    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
            Edit Alumni
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Perbarui data alumni dan informasi tracer study.
        </p>
    </div>

    <form method="POST" action="{{ route('alumni.update', $alumni) }}"
          class="bg-white dark:bg-gray-800 shadow-sm rounded-xl p-6">

        @csrf
        @method('PUT')

        {{-- DATA ALUMNI --}}
        <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
                Data Alumni
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Nama --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Nama
                    </label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama', $alumni->nama) }}"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    @error('nama')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Angkatan --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Angkatan
                    </label>

                    <input
                        type="text"
                        name="angkatan"
                        value="{{ old('angkatan', $alumni->angkatan) }}"
                        placeholder="2021"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    @error('angkatan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $alumni->email) }}"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pekerjaan --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Pekerjaan
                    </label>

                    <input
                        type="text"
                        name="pekerjaan"
                        value="{{ old('pekerjaan', $alumni->pekerjaan) }}"
                        placeholder="Contoh: Software Engineer"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    @error('pekerjaan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Fakultas --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Fakultas
                    </label>

                    <select
                        name="fakultas_id"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">-- Pilih Fakultas --</option>

                        @foreach($fakultas as $f)
                            <option
                                value="{{ $f->id }}"
                                @selected(old('fakultas_id', $alumni->fakultas_id) == $f->id)
                            >
                                {{ $f->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('fakultas_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- TRACER STUDY --}}
        <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">

            <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
                Tracer Study
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Status Setelah Lulus
                    </label>

                    <select
                        name="status"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">-- Pilih Status --</option>

                        <option value="Bekerja"
                            @selected(old('status', $alumni->status) == 'Bekerja')>
                            Bekerja
                        </option>

                        <option value="Wirausaha"
                            @selected(old('status', $alumni->status) == 'Wirausaha')>
                            Wirausaha
                        </option>

                        <option value="Melanjutkan Studi"
                            @selected(old('status', $alumni->status) == 'Melanjutkan Studi')>
                            Melanjutkan Studi
                        </option>

                        <option value="Belum Bekerja"
                            @selected(old('status', $alumni->status) == 'Belum Bekerja')>
                            Belum Bekerja
                        </option>
                    </select>

                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Perusahaan --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Perusahaan / Institusi
                    </label>

                    <input
                        type="text"
                        name="perusahaan"
                        value="{{ old('perusahaan', $alumni->perusahaan) }}"
                        placeholder="Contoh: PT ABC Indonesia"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    @error('perusahaan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jabatan --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Jabatan
                    </label>

                    <input
                        type="text"
                        name="jabatan"
                        value="{{ old('jabatan', $alumni->jabatan) }}"
                        placeholder="Contoh: Backend Developer"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    @error('jabatan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Bidang Pekerjaan --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Bidang Pekerjaan
                    </label>

                    <input
                        type="text"
                        name="bidang_pekerjaan"
                        value="{{ old('bidang_pekerjaan', $alumni->bidang_pekerjaan) }}"
                        placeholder="Contoh: Software Development"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    @error('bidang_pekerjaan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- BUTTON --}}
        <div class="mt-8 flex gap-3">

            <button
                type="submit"
                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium transition"
            >
                Update Alumni
            </button>

            <a
                href="{{ route('alumni.index') }}"
                class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition"
            >
                Kembali
            </a>

        </div>

    </form>
</div>
@endsection