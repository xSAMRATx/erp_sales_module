<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    // Workflow: root sends guests to login through the dashboard guard.
    public function test_root_redirects_to_dashboard(): void
    {
        $this->get('/')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    // Workflow: logged-in user lands on the dashboard.
    public function test_user_can_view_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')->assertOk()->assertSee('Total Revenue');
    }
}
