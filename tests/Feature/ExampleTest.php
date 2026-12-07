<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_publik_dan_login(): void
    {
        $this->get('/')->assertOk()->assertSee(config('rental.nama'));
        $this->get('/masuk')->assertOk();
        $this->get('/daftar')->assertOk();
        $this->get('/admin/login')->assertOk();
    }

    public function test_tamu_diarahkan_ke_login_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }
}
