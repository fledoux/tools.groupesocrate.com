<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_homepage_displays_the_dashboard_for_a_connected_user(): void
    {
        $this->actingAs(User::factory()->make())
            ->get('/')
            ->assertOk()
            ->assertViewIs('dashboard');
    }

    public function test_the_homepage_redirects_a_guest_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }
}
