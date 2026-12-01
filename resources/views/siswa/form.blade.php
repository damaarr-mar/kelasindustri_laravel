{{-- Mengecek apakah data siswa tersedia untuk proses edit --}}
@php
    $isEdit = isset($siswa);
@endphp

{{-- Membuat layout formulir dengan 2 kolom pada layar sedang ke atas --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    {{-- Bagian input Nomor Induk --}}
    <div>
        {{-- Label untuk input nomor induk --}}
        <label for="nomor_induk" class="block text-sm font-medium text-slate-700 mb-1.5">
            Nomor Induk <span class="text-rose-600">*</span>
        </label>

        {{-- Input untuk memasukkan nomor induk siswa --}}
        <input
            type="text"
            id="nomor_induk"
            name="nomor_induk"
            value="{{ old('nomor_induk', $isEdit ? $siswa->nomor_induk : '') }}"
            placeholder="Contoh: 2026001"
            class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('nomor_induk') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-white' }}"
            required
        >

        {{-- Menampilkan pesan error jika nomor induk tidak valid --}}
        @error('nomor_induk')
            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Bagian input Nama Lengkap --}}
    <div>
        {{-- Label untuk input nama lengkap --}}
        <label for="nama_lengkap" class="block text-sm font-medium text-slate-700 mb-1.5">
            Nama Lengkap <span class="text-rose-600">*</span>
        </label>

        {{-- Input untuk memasukkan nama lengkap siswa --}}
        <input
            type="text"
            id="nama_lengkap"
            name="nama_lengkap"
            value="{{ old('nama_lengkap', $isEdit ? $siswa->nama_lengkap : '') }}"
            placeholder="Masukkan nama lengkap siswa"
            class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('nama_lengkap') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-white' }}"
            required
        >

        {{-- Menampilkan pesan error jika nama lengkap tidak valid --}}
        @error('nama_lengkap')
            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Bagian pilihan Jenis Kelamin --}}
    <div>
        {{-- Label untuk pilihan jenis kelamin --}}
        <label for="jenis_kelamin" class="block text-sm font-medium text-slate-700 mb-1.5">
            Jenis Kelamin <span class="text-rose-600">*</span>
        </label>

        {{-- Dropdown untuk memilih jenis kelamin --}}
        <select
            id="jenis_kelamin"
            name="jenis_kelamin"
            class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('jenis_kelamin') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-white' }}"
            required
        >
            {{-- Pilihan default sebelum memilih jenis kelamin --}}
            <option value="">-- Pilih Jenis Kelamin --</option>

            {{-- Memilih Laki-laki jika data sebelumnya sesuai --}}
            <option value="Laki-laki" @selected(old('jenis_kelamin', $isEdit ? $siswa->jenis_kelamin : '') === 'Laki-laki')>
                Laki-laki
            </option>

            {{-- Memilih Perempuan jika data sebelumnya sesuai --}}
            <option value="Perempuan" @selected(old('jenis_kelamin', $isEdit ? $siswa->jenis_kelamin : '') === 'Perempuan')>
                Perempuan
            </option>
        </select>

        {{-- Menampilkan pesan error jika jenis kelamin belum valid --}}
        @error('jenis_kelamin')
            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Bagian input Email --}}
    <div>
        {{-- Label untuk input email --}}
        <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
            Email <span class="text-rose-600">*</span>
        </label>

        {{-- Input untuk memasukkan email siswa --}}
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $isEdit ? $siswa->email : '') }}"
            placeholder="siswa@contoh.sch.id"
            class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('email') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-white' }}"
            required
        >

        {{-- Menampilkan pesan error jika email tidak valid --}}
        @error('email')
            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Bagian input Tempat Lahir --}}
    <div>
        {{-- Label untuk input tempat lahir --}}
        <label for="tempat_lahir" class="block text-sm font-medium text-slate-700 mb-1.5">
            Tempat Lahir <span class="text-rose-600">*</span>
        </label>

        {{-- Input untuk memasukkan tempat lahir siswa --}}
        <input
            type="text"
            id="tempat_lahir"
            name="tempat_lahir"
            value="{{ old('tempat_lahir', $isEdit ? $siswa->tempat_lahir : '') }}"
            placeholder="Contoh: Malang"
            class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('tempat_lahir') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-white' }}"
            required
        >

        {{-- Menampilkan pesan error jika tempat lahir tidak valid --}}
        @error('tempat_lahir')
            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Bagian input Tanggal Lahir --}}
    <div>
        {{-- Label untuk input tanggal lahir --}}
        <label for="tanggal_lahir" class="block text-sm font-medium text-slate-700 mb-1.5">
            Tanggal Lahir <span class="text-rose-600">*</span>
        </label>

        {{-- Input tanggal lahir dengan format tanggal --}}
        <input
            type="date"
            id="tanggal_lahir"
            name="tanggal_lahir"
            value="{{ old('tanggal_lahir', $isEdit && $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('Y-m-d') : '') }}"
            class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('tanggal_lahir') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-white' }}"
            required
        >

        {{-- Menampilkan pesan error jika tanggal lahir tidak valid --}}
        @error('tanggal_lahir')
            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Bagian input Nomor Telepon, dibuat memenuhi 2 kolom --}}
    <div class="md:col-span-2">
        {{-- Label untuk input nomor telepon --}}
        <label for="nomor_telepon" class="block text-sm font-medium text-slate-700 mb-1.5">
            Nomor Telepon <span class="text-rose-600">*</span>
        </label>

        {{-- Input untuk memasukkan nomor telepon siswa --}}
        <input
            type="text"
            id="nomor_telepon"
            name="nomor_telepon"
            value="{{ old('nomor_telepon', $isEdit ? $siswa->nomor_telepon : '') }}"
            placeholder="Contoh: 081234567890"
            class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('nomor_telepon') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-white' }}"
            required
        >

        {{-- Menampilkan pesan error jika nomor telepon tidak valid --}}
        @error('nomor_telepon')
            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Bagian input Alamat, dibuat memenuhi 2 kolom --}}
    <div class="md:col-span-2">
        {{-- Label untuk input alamat --}}
        <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1.5">
            Alamat <span class="text-rose-600">*</span>
        </label>

        {{-- Textarea untuk memasukkan alamat lengkap siswa --}}
        <textarea
            id="alamat"
            name="alamat"
            rows="3"
            placeholder="Masukkan alamat lengkap siswa"
            class="w-full rounded-lg border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('alamat') ? 'border-rose-400 bg-rose-50' : 'border-slate-300 bg-white' }}"
            required
        >{{ old('alamat', $isEdit ? $siswa->alamat : '') }}</textarea>

        {{-- Menampilkan pesan error jika alamat tidak valid --}}
        @error('alamat')
            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

</div>
{{-- Menutup layout formulir --}}