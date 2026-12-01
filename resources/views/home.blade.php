@extends('layouts.app')

@section('title', 'Beranda - Manajemen Data Siswa')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700 mb-3">
                    Kelas Industri &middot; Laravel Development
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">
                    Aplikasi Manajemen Data Siswa
                </h1>
                <p class="mt-2 text-slate-600 max-w-2xl text-sm sm:text-base">
                    Kelola data identitas siswa dengan mudah: tambah data baru, lihat daftar dan detail informasi, ubah data, hapus data, serta cari atau saring data siswa secara cepat.
                </p>
            </div>

            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('siswa.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Lihat Data Siswa
                </a>
                <a href="{{ route('siswa.create') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition">
                    + Tambah Siswa
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Total Siswa</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalSiswa }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Laki-laki</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">{{ $totalLakiLaki }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Perempuan</p>
            <p class="mt-2 text-3xl font-bold text-pink-600">{{ $totalPerempuan }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-semibold text-slate-900">Siswa Terbaru</h2>
            <a href="{{ route('siswa.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">
                Lihat semua &rarr;
            </a>
        </div>

        @if ($siswaTerbaru->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm text-slate-500">Belum ada data siswa yang tersimpan.</p>
                <a href="{{ route('siswa.create') }}"
                   class="mt-4 inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition">
                    Tambah Siswa Pertama
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Nomor Induk</th>
                            <th class="px-6 py-3">Nama Lengkap</th>
                            <th class="px-6 py-3">Jenis Kelamin</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach ($siswaTerbaru as $siswa)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-3.5 font-medium text-slate-900">{{ $siswa->nomor_induk }}</td>
                                <td class="px-6 py-3.5 text-slate-800">{{ $siswa->nama_lengkap }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'bg-blue-50 text-blue-700' : 'bg-pink-50 text-pink-700' }}">
                                        {{ $siswa->jenis_kelamin }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $siswa->email }}</td>
                                <td class="px-6 py-3.5 text-right">
                                    <a href="{{ route('siswa.show', $siswa) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
