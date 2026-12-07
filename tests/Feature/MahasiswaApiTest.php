<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_mahasiswa_api_status_200(): void
    {
        $response = $this->getJson('/api/mahasiswa');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'pesan',
            'jumlah_data',
            'data',
        ]);
    }

    public function test_post_tambah_mahasiswa_berhasil_201(): void
    {
        $payload = [
            'nim'     => '2410114999',
            'nama'    => 'Arshanda Amudhia',
            'jurusan' => 'Teknik Informatika',
            'ipk'     => 3.90,
        ];

        $response = $this->postJson('/api/mahasiswa', $payload);
        $response->assertStatus(201);
        $response->assertJson([
            'status' => true,
        ]);

        $this->assertDatabaseHas('mahasiswas', [
            'nim' => '2410114999',
        ]);
    }

    public function test_post_tambah_mahasiswa_validasi_gagal_422(): void
    {
        $payload = [
            'nim'     => '',
            'nama'    => '',
            'jurusan' => '',
            'ipk'     => 5.00, // IPK max 4.00
        ];

        $response = $this->postJson('/api/mahasiswa', $payload);
        $response->assertStatus(422);
        $response->assertJson([
            'status' => false,
        ]);
        $response->assertJsonValidationErrors(['nim', 'nama', 'jurusan', 'ipk']);
    }

    public function test_get_detail_mahasiswa_200(): void
    {
        $mhs = Mahasiswa::create([
            'nim'     => '2410114001',
            'nama'    => 'Budi Santoso',
            'jurusan' => 'Teknik Informatika',
            'ipk'     => 3.75,
        ]);

        $response = $this->getJson('/api/mahasiswa/' . $mhs->id);
        $response->assertStatus(200);
        $response->assertJson([
            'status' => true,
            'data'   => [
                'nim' => '2410114001',
            ]
        ]);
    }

    public function test_delete_mahasiswa_200(): void
    {
        $mhs = Mahasiswa::create([
            'nim'     => '2410114002',
            'nama'    => 'Siti Aminah',
            'jurusan' => 'Sistem Informasi',
            'ipk'     => 3.80,
        ]);

        $response = $this->deleteJson('/api/mahasiswa/' . $mhs->id);
        $response->assertStatus(200);
        $this->assertDatabaseMissing('mahasiswas', [
            'id' => $mhs->id,
        ]);
    }
}
