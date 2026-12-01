{{-- Menggunakan layout utama aplikasi --}}
@extends('layouts.app')

{{-- Mengatur judul halaman --}}
@section('title', 'Daftar Data Siswa')

{{-- Memulai bagian konten halaman --}}
@section('content')

    {{-- Mengatur posisi judul dan tombol tambah secara responsif --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        {{-- Bagian judul dan deskripsi --}}
        <div>
            {{-- Menampilkan judul halaman --}}
            <h1 class="text-2xl font-bold text-slate-900">Daftar Data Siswa</h1>

            {{-- Menampilkan deskripsi halaman --}}
            <p class="mt-1 text-sm text-slate-600">
                Kelola seluruh data siswa yang tersimpan di database.
            </p>
        </div>

        {{-- Tombol menuju halaman tambah data siswa --}}
        <a href="{{ route('siswa.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition">
            + Tambah Data Siswa
        </a>
    </div>

    {{-- Membuat kotak pencarian dan penyaringan data --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6 shadow-sm">

        {{-- Form pencarian menggunakan metode GET --}}
        <form action="{{ route('siswa.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">

            {{-- Bagian input pencarian siswa --}}
            <div class="md:col-span-6">
                {{-- Label pencarian yang hanya digunakan oleh pembaca layar --}}
                <label for="q" class="sr-only">Cari siswa</label>

                {{-- Input untuk mencari data siswa --}}
                <input
                    type="text"
                    id="q"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nomor induk, nama, email, tempat lahir, atau alamat..."
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            {{-- Bagian filter jenis kelamin --}}
            <div class="md:col-span-3">
                {{-- Label filter yang hanya digunakan oleh pembaca layar --}}
                <label for="jenis_kelamin" class="sr-only">Filter Jenis Kelamin</label>

                {{-- Dropdown untuk menyaring data berdasarkan jenis kelamin --}}
                <select
                    id="jenis_kelamin"
                    name="jenis_kelamin"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    {{-- Pilihan untuk menampilkan semua jenis kelamin --}}
                    <option value="">Semua Jenis Kelamin</option>

                    {{-- Memilih filter laki-laki jika sesuai dengan pilihan sebelumnya --}}
                    <option value="Laki-laki" @selected($jenisKelamin === 'Laki-laki')>Laki-laki</option>

                    {{-- Memilih filter perempuan jika sesuai dengan pilihan sebelumnya --}}
                    <option value="Perempuan" @selected($jenisKelamin === 'Perempuan')>Perempuan</option>
                </select>
            </div>

            {{-- Bagian tombol pencarian dan reset --}}
            <div class="md:col-span-3 flex items-center gap-2">

                {{-- Tombol untuk menjalankan pencarian dan filter --}}
                <button type="submit"
                        class="flex-1 rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900 transition">
                    Cari / Saring
                </button>

                {{-- Menampilkan tombol reset jika pencarian atau filter sedang digunakan --}}
                @if ($search !== '' || $jenisKelamin !== '')
                    {{-- Menghapus pencarian dan filter dengan kembali ke halaman index --}}
                    <a href="{{ route('siswa.index') }}"
                       class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
        {{-- Menutup form pencarian --}}
    </div>

    {{-- Membuat kotak utama untuk menampilkan tabel data siswa --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        {{-- Mengecek apakah data siswa kosong --}}
        @if ($siswas->isEmpty())

            {{-- Menampilkan pesan jika tidak ada data --}}
            <div class="p-10 text-center">

                {{-- Menampilkan pesan sesuai kondisi pencarian --}}
                <p class="text-sm font-medium text-slate-700">
                    @if ($search !== '' || $jenisKelamin !== '')
                        {{-- Pesan jika pencarian atau filter tidak menemukan data --}}
                        Tidak ditemukan data siswa yang sesuai dengan pencarian atau penyaringan.
                    @else
                        {{-- Pesan jika database belum memiliki data siswa --}}
                        Belum ada data siswa.
                    @endif
                </p>

                {{-- Membuat tombol tindakan ketika data kosong --}}
                <div class="mt-4 flex justify-center gap-3">

                    {{-- Jika pencarian aktif, tampilkan tombol untuk melihat semua data --}}
                    @if ($search !== '' || $jenisKelamin !== '')
                        <a href="{{ route('siswa.index') }}"
                           class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                            Tampilkan Semua
                        </a>
                    @else
                        {{-- Jika belum ada data, tampilkan tombol tambah siswa --}}
                        <a href="{{ route('siswa.create') }}"
                           class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                            + Tambah Siswa Baru
                        </a>
                    @endif
                </div>
            </div>

        {{-- Jika data siswa tersedia, tampilkan tabel --}}
        @else

            {{-- Membuat tabel yang dapat digeser secara horizontal --}}
            <div class="overflow-x-auto">

                {{-- Membuat tabel daftar siswa --}}
                <table class="min-w-full divide-y divide-slate-200 text-sm">

                    {{-- Bagian kepala tabel --}}
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            {{-- Kolom nomor urut --}}
                            <th class="px-5 py-3.5">No</th>

                            {{-- Kolom nomor induk --}}
                            <th class="px-5 py-3.5">Nomor Induk</th>

                            {{-- Kolom nama lengkap --}}
                            <th class="px-5 py-3.5">Nama Lengkap</th>

                            {{-- Kolom jenis kelamin --}}
                            <th class="px-5 py-3.5">Jenis Kelamin</th>

                            {{-- Kolom tempat dan tanggal lahir --}}
                            <th class="px-5 py-3.5">Tempat, Tgl Lahir</th>

                            {{-- Kolom nomor telepon --}}
                            <th class="px-5 py-3.5">No. Telepon</th>

                            {{-- Kolom email --}}
                            <th class="px-5 py-3.5">Email</th>

                            {{-- Kolom tombol tindakan --}}
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Bagian isi tabel --}}
                    <tbody class="divide-y divide-slate-200 bg-white">

                        {{-- Mengulang data siswa satu per satu --}}
                        @foreach ($siswas as $index => $siswa)

                            {{-- Membuat baris untuk setiap siswa --}}
                            <tr class="hover:bg-slate-50 transition">

                                {{-- Menampilkan nomor urut berdasarkan pagination --}}
                                <td class="px-5 py-3.5 text-slate-500">{{ $siswas->firstItem() + $index }}</td>

                                {{-- Menampilkan nomor induk siswa --}}
                                <td class="px-5 py-3.5 font-medium text-slate-900 whitespace-nowrap">{{ $siswa->nomor_induk }}</td>

                                {{-- Menampilkan nama lengkap siswa --}}
                                <td class="px-5 py-3.5 font-medium text-slate-800">{{ $siswa->nama_lengkap }}</td>

                                {{-- Menampilkan jenis kelamin siswa --}}
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    {{-- Mengatur warna label berdasarkan jenis kelamin --}}
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'bg-blue-50 text-blue-700' : 'bg-pink-50 text-pink-700' }}">
                                        {{ $siswa->jenis_kelamin }}
                                    </span>
                                </td>

                                {{-- Menampilkan tempat dan tanggal lahir --}}
                                <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">
                                    {{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir->format('d/m/Y') }}
                                </td>

                                {{-- Menampilkan nomor telepon --}}
                                <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ $siswa->nomor_telepon }}</td>

                                {{-- Menampilkan email --}}
                                <td class="px-5 py-3.5 text-slate-600">{{ $siswa->email }}</td>

                                {{-- Bagian tombol aksi pada setiap data --}}
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    {{-- Mengatur tombol aksi secara berjejer --}}
                                    <div class="inline-flex items-center gap-2">

                                        {{-- Tombol untuk melihat detail siswa --}}
                                        <a href="{{ route('siswa.show', $siswa) }}"
                                           class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-200 transition">
                                            Detail
                                        </a>

                                        {{-- Tombol untuk mengubah data siswa --}}
                                        <a href="{{ route('siswa.edit', $siswa) }}"
                                           class="rounded-md bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700 hover:bg-amber-100 transition">
                                            Ubah
                                        </a>

                                        {{-- Form untuk menghapus data siswa --}}
                                        <form action="{{ route('siswa.destroy', $siswa) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus data siswa {{ $siswa->nama_lengkap }}?')">

                                            {{-- Token keamanan CSRF --}}
                                            @csrf

                                            {{-- Mengubah metode POST menjadi DELETE --}}
                                            @method('DELETE')

                                            {{-- Tombol untuk menghapus data siswa --}}
                                            <button type="submit"
                                                    class="rounded-md bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-100 transition">
                                                Hapus
                                            </button>
                                        </form>
                                        {{-- Menutup form hapus --}}
                                    </div>
                                </td>
                            </tr>
                            {{-- Menutup baris siswa --}}
                        @endforeach
                        {{-- Mengakhiri perulangan siswa --}}
                    </tbody>
                    {{-- Menutup isi tabel --}}
                </table>
                {{-- Menutup tabel --}}
            </div>
            {{-- Menutup pembungkus tabel --}}

            {{-- Mengecek apakah data memiliki lebih dari satu halaman --}}
            @if ($siswas->hasPages())

                {{-- Membuat bagian pagination --}}
                <div class="px-5 py-4 border-t border-slate-200 bg-slate-50">

                    {{-- Menampilkan tombol navigasi halaman --}}
                    {{ $siswas->links() }}
                </div>
            @endif
            {{-- Mengakhiri pengecekan pagination --}}
        @endif
        {{-- Mengakhiri pengecekan data kosong --}}
    </div>
    {{-- Menutup kotak utama tabel --}}

@endsection
{{-- Mengakhiri bagian konten halaman --}}