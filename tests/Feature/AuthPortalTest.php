<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_register_dan_login_dapat_diakses(): void
    {
        $resReg = $this->get('/register');
        $resReg->assertStatus(200);
        $resReg->assertSee('Registrasi Akun Kampus');

        $resLogin = $this->get('/login');
        $resLogin->assertStatus(200);
        $resLogin->assertSee('Login Portal Akademik');
    }

    public function test_registrasi_dan_login_mahasiswa_berhasil(): void
    {
        $resPost = $this->post('/register', [
            'name' => 'Dimas Mahasiswa',
            'email' => 'dimas@kampus.ac.id',
            'password' => 'secret123',
            'role' => 'mahasiswa',
        ]);

        $resPost->assertRedirect('/login');
        $this->assertDatabaseHas('users', [
            'email' => 'dimas@kampus.ac.id',
            'role' => 'mahasiswa',
        ]);

        $resLogin = $this->post('/login', [
            'email' => 'dimas@kampus.ac.id',
            'password' => 'secret123',
        ]);
        $resLogin->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_otorisasi_role_mahasiswa(): void
    {
        $userMhs = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $resKrs = $this->actingAs($userMhs)->get('/krs-mahasiswa');
        $resKrs->assertStatus(200);
        $resKrs->assertSee('Halaman Pengisian KRS Mahasiswa');

        $resAdmin = $this->actingAs($userMhs)->get('/panel-admin');
        $resAdmin->assertStatus(403);
    }

    public function test_otorisasi_role_admin(): void
    {
        $userAdmin = User::factory()->create([
            'role' => 'admin',
        ]);

        $resAdmin = $this->actingAs($userAdmin)->get('/panel-admin');
        $resAdmin->assertStatus(200);
        $resAdmin->assertSee('Panel Ruang Server Admin');

        $resKrs = $this->actingAs($userAdmin)->get('/krs-mahasiswa');
        $resKrs->assertStatus(403);
    }

    public function test_pengguna_belum_login_dibatasi_ke_dashboard(): void
    {
        $res = $this->get('/dashboard');
        $res->assertRedirect('/login');
    }

    public function test_logout_berhasil(): void
    {
        $user = User::factory()->create();
        $res = $this->actingAs($user)->post('/logout');
        $res->assertRedirect('/login');
        $this->assertGuest();
    }
}
