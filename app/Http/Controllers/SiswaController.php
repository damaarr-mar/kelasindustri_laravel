<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    /**
     * Menampilkan halaman utama aplikasi beserta ringkasan informasi siswa.
     */
    public function home(): View
    {
        $totalSiswa = Siswa::count();
        $totalLakiLaki = Siswa::where('jenis_kelamin', 'Laki-laki')->count();
        $totalPerempuan = Siswa::where('jenis_kelamin', 'Perempuan')->count();
        $siswaTerbaru = Siswa::latest()->limit(5)->get();

        return view('home', compact(
            'totalSiswa',
            'totalLakiLaki',
            'totalPerempuan',
            'siswaTerbaru'
        ));
    }

    /**
     * Menampilkan daftar data siswa dengan fitur pencarian dan penyaringan.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $jenisKelamin = (string) $request->query('jenis_kelamin', '');

        $siswas = Siswa::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nomor_induk', 'like', "%{$search}%")
                        ->orWhere('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('tempat_lahir', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->when(in_array($jenisKelamin, ['Laki-laki', 'Perempuan'], true), function ($query) use ($jenisKelamin) {
                $query->where('jenis_kelamin', $jenisKelamin);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('siswa.index', compact('siswas', 'search', 'jenisKelamin'));
    }

    /**
     * Menampilkan form tambah data siswa.
     */
    public function create(): View
    {
        return view('siswa.create');
    }

    /**
     * Menyimpan data siswa baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSiswa($request);

        Siswa::create($validated);

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu siswa.
     */
    public function show(Siswa $siswa): View
    {
        return view('siswa.show', compact('siswa'));
    }

    /**
     * Menampilkan form ubah data siswa.
     */
    public function edit(Siswa $siswa): View
    {
        return view('siswa.edit', compact('siswa'));
    }

    /**
     * Memperbarui data siswa di database.
     */
    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $validated = $this->validateSiswa($request, $siswa);

        $siswa->update($validated);

        return redirect()
            ->route('siswa.show', $siswa)
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Menghapus data siswa dari database.
     */
    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->delete();

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    /**
     * Memvalidasi input data siswa untuk proses tambah dan ubah.
     *
     * @return array<string, mixed>
     */
    private function validateSiswa(Request $request, ?Siswa $siswa = null): array
    {
        return $request->validate(
            [
                'nomor_induk' => [
                    'required',
                    'string',
                    'max:30',
                    Rule::unique('siswas', 'nomor_induk')->ignore($siswa?->id),
                ],
                'nama_lengkap' => ['required', 'string', 'max:255'],
                'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
                'tempat_lahir' => ['required', 'string', 'max:100'],
                'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
                'alamat' => ['required', 'string', 'max:1000'],
                'nomor_telepon' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('siswas', 'email')->ignore($siswa?->id),
                ],
            ],
            [
                'required' => ':attribute wajib diisi.',
                'email' => 'Format :attribute tidak valid.',
                'unique' => ':attribute sudah terdaftar.',
                'in' => ':attribute harus dipilih antara Laki-laki atau Perempuan.',
                'date' => 'Format :attribute tidak valid.',
                'before_or_equal' => ':attribute tidak boleh melebihi tanggal hari ini.',
                'regex' => 'Format :attribute tidak valid (8-20 karakter angka).',
                'max' => ':attribute maksimal :max karakter.',
            ],
            [
                'nomor_induk' => 'Nomor induk',
                'nama_lengkap' => 'Nama lengkap',
                'jenis_kelamin' => 'Jenis kelamin',
                'tempat_lahir' => 'Tempat lahir',
                'tanggal_lahir' => 'Tanggal lahir',
                'alamat' => 'Alamat',
                'nomor_telepon' => 'Nomor telepon',
                'email' => 'Email',
            ]
        );
    }
}
