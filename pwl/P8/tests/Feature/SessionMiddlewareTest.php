<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_bisa_membuka_dashboard_admin(): void
    {
        $this->get('/admin/dashboard')
            ->assertRedirect(route('mahasiswa.index'))
            ->assertSessionHas('error');
    }

    public function test_user_biasa_tidak_bisa_membuka_dashboard_admin(): void
    {
        $this->withSession(['role' => 'user', 'username' => 'tamu'])
            ->get('/admin/dashboard')
            ->assertRedirect(route('mahasiswa.index'))
            ->assertSessionHas('error');
    }

    public function test_admin_bisa_membuka_dashboard_dan_kelola_pengguna(): void
    {
        $this->withSession(['role' => 'admin', 'username' => 'fatan'])
            ->get('/admin/dashboard')
            ->assertOk();

        $this->withSession(['role' => 'admin', 'username' => 'fatan'])
            ->get('/admin/kelola-pengguna')
            ->assertOk();
    }

    public function test_simpan_session_dan_flash_data(): void
    {
        $this->post(route('session.masuk-admin'))
            ->assertRedirect(route('session.index'))
            ->assertSessionHas('user_id', 1)
            ->assertSessionHas('role', 'admin')
            ->assertSessionHas('username', 'fatan')
            ->assertSessionHas('status');
    }

    public function test_forget_role_menghapus_kunci_role(): void
    {
        $this->withSession(['role' => 'admin']);

        $this->post(route('session.hapus-role'))
            ->assertRedirect(route('session.index'))
            ->assertSessionMissing('role');
    }

    public function test_flush_menghapus_seluruh_session(): void
    {
        $this->withSession(['user_id' => 1, 'role' => 'admin', 'username' => 'fatan']);

        $this->post(route('session.flush'))
            ->assertRedirect(route('session.index'))
            ->assertSessionMissing('user_id')
            ->assertSessionMissing('role')
            ->assertSessionMissing('username');
    }
}
