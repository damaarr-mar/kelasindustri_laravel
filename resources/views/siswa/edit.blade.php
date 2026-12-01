{{-- Menggunakan layout utama dari layouts/app.blade.php --}}
@extends('layouts.app')

{{-- Mengatur judul halaman dan menampilkan nama siswa --}}
@section('title', 'Ubah Data Siswa - ' . $siswa->nama_lengkap)

{{-- Memulai bagian konten halaman --}}
@section('content')

    {{-- Membuat pembungkus halaman dengan lebar maksimal dan posisi tengah --}}
    <div class="max-w-3xl mx-auto">

        {{-- Mengatur bagian judul dan tombol kembali --}}
        <div class="mb-6 flex items-center justify-between gap-4">

            {{-- Bagian judul dan deskripsi --}}
            <div>
                {{-- Menampilkan judul halaman --}}
                <h1 class="text-2xl font-bold text-slate-900">Ubah Data Siswa</h1>

                {{-- Menampilkan keterangan dan nama siswa --}}
                <p class="mt-1 text-sm text-slate-600">
                    Perbarui informasi untuk siswa <span class="font-medium text-slate-800">{{ $siswa->nama_lengkap }}</span>.
                </p>
            </div>

            {{-- Tombol kembali ke halaman detail siswa --}}
            <a href="{{ route('siswa.show', $siswa) }}"
               class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                &larr; Kembali
            </a>
        </div>

        {{-- Membuat kotak formulir dengan background putih, border, dan shadow --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">

            {{-- Membuat form untuk mengubah data siswa melalui route siswa.update --}}
            <form action="{{ route('siswa.update', $siswa) }}" method="POST" class="space-y-6">

                {{-- Menambahkan token CSRF untuk keamanan formulir --}}
                @csrf

                {{-- Mengubah metode POST menjadi PUT untuk proses update data --}}
                @method('PUT')

                {{-- Memanggil form siswa dan mengirim data siswa yang akan diedit --}}
                @include('siswa.form', ['siswa' => $siswa])

                {{-- Membuat bagian tombol batal dan perbarui --}}
                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">

                    {{-- Tombol batal, kembali ke halaman detail siswa --}}
                    <a href="{{ route('siswa.show', $siswa) }}"
                       class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                        Batal
                    </a>

                    {{-- Tombol untuk mengirim perubahan data siswa --}}
                    <button type="submit"
                            class="rounded-lg bg-amber-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-amber-700 transition">
                        Perbarui Data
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