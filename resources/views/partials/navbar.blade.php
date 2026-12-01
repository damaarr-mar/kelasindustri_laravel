<header class="bg-white border-b border-slate-200 sticky top-0 z-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-semibold text-slate-900">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-white text-sm font-bold">
                    MS
                </span>
                <span>Manajemen Siswa</span>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3 text-sm font-medium">
                <a href="{{ route('home') }}"
                   class="px-3 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Beranda
                </a>
                <a href="{{ route('siswa.index') }}"
                   class="px-3 py-2 rounded-lg transition {{ request()->routeIs('siswa.index', 'siswa.show', 'siswa.edit') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Data Siswa
                </a>
                <a href="{{ route('siswa.create') }}"
                   class="px-3.5 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                    + Tambah Siswa
                </a>
            </nav>
        </div>
    </div>
</header>
