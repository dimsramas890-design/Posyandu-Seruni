<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_login_and_login_page_loads(): void
    {
        $this->get('/')->assertRedirect(route('login'));

        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('PosyanduCare');
        $response->assertSee('Lupa kata sandi?');
    }
}
