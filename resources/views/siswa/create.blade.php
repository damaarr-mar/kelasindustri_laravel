{{-- Menggunakan layout utama dari layouts/app.blade.php --}}
@extends('layouts.app')

{{-- Mengatur judul halaman menjadi Tambah Data Siswa --}}
@section('title', 'Tambah Data Siswa')

{{-- Memulai bagian konten halaman --}}
@section('content')

    {{-- Membuat pembungkus halaman dengan lebar maksimal dan posisi tengah --}}
    <div class="max-w-3xl mx-auto">

        {{-- Mengatur bagian judul halaman dan tombol kembali --}}
        <div class="mb-6 flex items-center justify-between gap-4">

            {{-- Menampilkan judul dan deskripsi halaman --}}
            <div>
                {{-- Menampilkan judul halaman --}}
                <h1 class="text-2xl font-bold text-slate-900">Tambah Data Siswa</h1>

                {{-- Menampilkan penjelasan halaman --}}
                <p class="mt-1 text-sm text-slate-600">
                    Lengkapi formulir berikut untuk menambahkan data siswa baru.
                </p>
            </div>

            {{-- Tombol untuk kembali ke halaman daftar siswa --}}
            <a href="{{ route('siswa.index') }}"
               class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                &larr; Kembali
            </a>
        </div>

        {{-- Membuat kotak formulir dengan background putih, border, dan shadow --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">

            {{-- Membuat form untuk mengirim data siswa ke route siswa.store menggunakan POST --}}
            <form action="{{ route('siswa.store') }}" method="POST" class="space-y-6">

                {{-- Menambahkan token CSRF untuk keamanan formulir Laravel --}}
                @csrf

                {{-- Memanggil file formulir siswa yang digunakan bersama --}}
                @include('siswa.form')

                {{-- Membuat bagian tombol batal dan simpan --}}
                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">

                    {{-- Tombol batal, kembali ke halaman daftar siswa --}}
                    <a href="{{ route('siswa.index') }}"
                       class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                        Batal
                    </a>

                    {{-- Tombol untuk mengirim dan menyimpan data siswa --}}
                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition">
                        Simpan Data
                    </button>
                </div>
            </form>
            {{-- Menutup formulir --}}
        </div>
        {{-- Menutup kotak formulir --}}
    </div>
    {{-- Menutup pembungkus halaman --}}

@endsection
{{-- Mengakhiri bagian konten halaman --}}