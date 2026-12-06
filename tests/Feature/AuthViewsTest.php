<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthViewsTest extends TestCase
{
    public function test_login_page_renders(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke akun anda');
    }

    public function test_register_page_renders(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Buat akun baru');
    }
}
