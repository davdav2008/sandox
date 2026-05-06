<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowcasePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_showcase_page_is_publicly_accessible(): void
    {
        $this->get(route('showcase'))
            ->assertOk()
            ->assertSee('Modern Laravel &amp; PHP Showcase', false);
    }

    public function test_showcase_page_displays_modern_practices(): void
    {
        $this->get(route('showcase'))
            ->assertOk()
            ->assertSee('Modern Laravel &amp; PHP Showcase', false)
            ->assertSee('Service Layer + DTOs for CSV imports');
    }
}
