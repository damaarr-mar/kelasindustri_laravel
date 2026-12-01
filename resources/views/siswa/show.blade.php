{{-- Mengatur layout utama yang digunakan --}}
@extends('layouts.app')

{{-- Mengatur judul halaman berdasarkan nama siswa --}}
@section('title', 'Detail Siswa - ' . $siswa->nama_lengkap)

{{-- Memulai bagian konten halaman --}}
@section('content')

    {{-- Membuat container agar konten berada di tengah dan tidak terlalu lebar --}}
    <div class="max-w-3xl mx-auto">

        {{-- Bagian header halaman dan tombol aksi --}}
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            {{-- Judul dan deskripsi halaman --}}
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Detail Informasi Siswa</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Informasi lengkap data siswa yang terdaftar.
                </p>
            </div>

            {{-- Kumpulan tombol navigasi dan aksi --}}
            <div class="flex items-center gap-2">

                {{-- Tombol untuk kembali ke daftar siswa --}}
                <a href="{{ route('siswa.index') }}"
                   class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    &larr; Daftar Siswa
                </a>

                {{-- Tombol untuk menuju halaman edit siswa --}}
                <a href="{{ route('siswa.edit', $siswa) }}"
                   class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-medium text-white hover:bg-amber-600 transition">
                    Ubah
                </a>

                {{-- Form untuk menghapus data siswa --}}
                <form action="{{ route('siswa.destroy', $siswa) }}"
                      method="POST"

                      {{-- Menampilkan konfirmasi sebelum menghapus data --}}
                      onsubmit="return confirm('Yakin ingin menghapus data siswa {{ $siswa->nama_lengkap }}?')">

                    {{-- Token keamanan Laravel untuk form --}}
                    @csrf

                    {{-- Mengubah metode POST menjadi DELETE --}}
                    @method('DELETE')

                    {{-- Tombol untuk menjalankan proses hapus --}}
                    <button type="submit"
                            class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white hover:bg-rose-700 transition">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        {{-- Card utama yang menampilkan detail data siswa --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            {{-- Header card berisi nama lengkap dan jenis kelamin --}}
            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                {{-- Menampilkan nama lengkap siswa --}}
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nama Lengkap</p>
                    <h2 class="text-xl font-bold text-slate-900">{{ $siswa->nama_lengkap }}</h2>
                </div>

                {{-- Badge jenis kelamin dengan warna berbeda --}}
                <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-medium {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                    {{ $siswa->jenis_kelamin }}
                </span>
            </div>

            {{-- dl digunakan untuk menampilkan daftar informasi beserta keterangannya --}}
            <dl class="divide-y divide-slate-200 text-sm">

                {{-- Baris informasi nomor induk siswa --}}
                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Nomor Induk</dt>
                    <dd class="sm:col-span-2 font-semibold text-slate-900">{{ $siswa->nomor_induk }}</dd>
                </div>

                {{-- Baris informasi tempat lahir --}}
                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Tempat Lahir</dt>
                    <dd class="sm:col-span-2 text-slate-800">{{ $siswa->tempat_lahir }}</dd>
                </div>

                {{-- Baris informasi tanggal lahir --}}
                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Tanggal Lahir</dt>

                    {{-- Mengubah format tanggal menjadi hari/bulan/tahun --}}
                    <dd class="sm:col-span-2 text-slate-800">{{ $siswa->tanggal_lahir->format('d/m/Y') }}</dd>
                </div>

                {{-- Baris informasi nomor telepon --}}
                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Nomor Telepon</dt>
                    <dd class="sm:col-span-2 text-slate-800">{{ $siswa->nomor_telepon }}</dd>
                </div>

                {{-- Baris informasi email --}}
                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Email</dt>
                    <dd class="sm:col-span-2 text-slate-800">{{ $siswa->email }}</dd>
                </div>

                {{-- Baris informasi alamat --}}
                <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Alamat</dt>

                    {{-- whitespace-pre-line menjaga baris baru pada teks alamat --}}
                    <dd class="sm:col-span-2 text-slate-800 whitespace-pre-line">{{ $siswa->alamat }}</dd>
                </div>
            </dl>
        </div>
    </div>

{{-- Mengakhiri bagian konten halaman --}}
@endsection