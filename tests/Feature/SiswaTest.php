<?php

namespace Tests\Feature;

use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaTest extends TestCase
{
    use RefreshDatabase;

    private function samplePayload(array $overrides = []): array
    {
        return array_merge([
            'nomor_induk' => '2026001',
            'nama_lengkap' => 'Budi Santoso',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Malang',
            'tanggal_lahir' => '2009-05-14',
            'alamat' => 'Jl. Merdeka No. 10, Malang',
            'nomor_telepon' => '081234567890',
            'email' => 'budi@contoh.sch.id',
        ], $overrides);
    }

    public function test_halaman_utama_menampilkan_ringkasan_data_siswa(): void
    {
        Siswa::create($this->samplePayload());
        Siswa::create($this->samplePayload([
            'nomor_induk' => '2026002',
            'nama_lengkap' => 'Siti Aminah',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'siti@contoh.sch.id',
        ]));

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Aplikasi Manajemen Data Siswa');
        $response->assertSee('Budi Santoso');
        $response->assertSee('Siti Aminah');
    }

    public function test_pengguna_dapat_melihat_daftar_dan_detail_siswa(): void
    {
        $siswa = Siswa::create($this->samplePayload());

        $indexResponse = $this->get(route('siswa.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('2026001');
        $indexResponse->assertSee('Budi Santoso');

        $showResponse = $this->get(route('siswa.show', $siswa));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Budi Santoso');
        $showResponse->assertSee('Jl. Merdeka No. 10, Malang');
        $showResponse->assertSee('081234567890');
    }

    public function test_pengguna_dapat_menambah_data_siswa(): void
    {
        $createResponse = $this->get(route('siswa.create'));
        $createResponse->assertStatus(200);

        $payload = $this->samplePayload();
        $storeResponse = $this->post(route('siswa.store'), $payload);

        $storeResponse->assertRedirect(route('siswa.index'));
        $storeResponse->assertSessionHas('success', 'Data siswa berhasil ditambahkan.');

        $this->assertDatabaseHas('siswas', [
            'nomor_induk' => '2026001',
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi@contoh.sch.id',
        ]);
    }

    public function test_validasi_menolak_input_tidak_valid_atau_duplikat(): void
    {
        Siswa::create($this->samplePayload());

        $emptyResponse = $this->post(route('siswa.store'), []);
        $emptyResponse->assertSessionHasErrors([
            'nomor_induk',
            'nama_lengkap',
            'jenis_kelamin',
            'tempat_lahir',
            'tanggal_lahir',
            'alamat',
            'nomor_telepon',
            'email',
        ]);

        $duplicateResponse = $this->post(route('siswa.store'), $this->samplePayload([
            'jenis_kelamin' => 'Lainnya',
            'nomor_telepon' => 'abc',
        ]));

        $duplicateResponse->assertSessionHasErrors([
            'nomor_induk',
            'email',
            'jenis_kelamin',
            'nomor_telepon',
        ]);
    }

    public function test_pengguna_dapat_mengubah_data_siswa(): void
    {
        $siswa = Siswa::create($this->samplePayload());

        $editResponse = $this->get(route('siswa.edit', $siswa));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Budi Santoso');

        $updatedPayload = $this->samplePayload([
            'nama_lengkap' => 'Budi Santoso Update',
            'alamat' => 'Jl. Soekarno Hatta No. 99',
        ]);

        $updateResponse = $this->put(route('siswa.update', $siswa), $updatedPayload);

        $updateResponse->assertRedirect(route('siswa.show', $siswa));
        $updateResponse->assertSessionHas('success', 'Data siswa berhasil diperbarui.');

        $this->assertDatabaseHas('siswas', [
            'id' => $siswa->id,
            'nama_lengkap' => 'Budi Santoso Update',
            'alamat' => 'Jl. Soekarno Hatta No. 99',
        ]);
    }

    public function test_pengguna_dapat_menghapus_data_siswa(): void
    {
        $siswa = Siswa::create($this->samplePayload());

        $deleteResponse = $this->delete(route('siswa.destroy', $siswa));

        $deleteResponse->assertRedirect(route('siswa.index'));
        $deleteResponse->assertSessionHas('success', 'Data siswa berhasil dihapus.');

        $this->assertDatabaseMissing('siswas', ['id' => $siswa->id]);
    }

    public function test_pencarian_dan_penyaringan_siswa_berfungsi(): void
    {
        Siswa::create($this->samplePayload([
            'nomor_induk' => '2026001',
            'nama_lengkap' => 'Ahmad Fauzi',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'ahmad@contoh.sch.id',
        ]));

        Siswa::create($this->samplePayload([
            'nomor_induk' => '2026002',
            'nama_lengkap' => 'Dewi Lestari',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Surabaya',
            'email' => 'dewi@contoh.sch.id',
        ]));

        $searchResponse = $this->get(route('siswa.index', ['q' => 'Dewi']));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Dewi Lestari');
        $searchResponse->assertDontSee('Ahmad Fauzi');

        $filterResponse = $this->get(route('siswa.index', ['jenis_kelamin' => 'Laki-laki']));
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Ahmad Fauzi');
        $filterResponse->assertDontSee('Dewi Lestari');
    }
}
