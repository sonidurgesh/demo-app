<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Guests visiting the home page end up on the login page.
     */
    public function test_guest_is_redirected_to_login_from_home_page(): void
    {
        // "/" redirects to the dashboard, which requires auth and redirects to login.
        $this->get('/')->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))->assertRedirect(route('login'));

        // The login page itself loads.
        $this->followingRedirects()
            ->get('/')
            ->assertOk()
            ->assertViewIs('auth.login');
    }
}
