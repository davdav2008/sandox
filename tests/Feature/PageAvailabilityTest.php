<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_accessible(): void
    {
        $this->get('/')->assertOk()->assertSee('CSV Intelligence Portal');
        $this->get('/features')->assertOk()->assertSee('Feature studio');
        $this->get('/roadmap')->assertOk()->assertSee('Delivery horizon');
        $this->get('/showcase')->assertOk()->assertSee('What this project demonstrates');
    }

    public function test_authenticated_pages_redirect_guests(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/profile')->assertRedirect('/login');
        $this->get('/admin/csv')->assertRedirect('/login');
        $this->get('/csv-data')->assertRedirect('/login');
    }

    public function test_authenticated_pages_are_accessible_for_signed_in_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('Modern CSV Intelligence Portal');
        $this->actingAs($user)->get('/profile')->assertOk();
        $this->actingAs($user)->get('/admin/csv')->assertOk()->assertSee('Expected CSV Format');
        $this->actingAs($user)->get('/csv-data')->assertOk()->assertSee('CSV Data Table');
        $this->actingAs($user)->get('/showcase')->assertOk()->assertSee('What this project demonstrates');
    }
}
