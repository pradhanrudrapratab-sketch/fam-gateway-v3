<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_renders_from_cms_defaults(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('FAMAPI')
            ->assertSee('mrkrishna payment gateway for developers');
    }

    public function test_non_admin_cannot_open_or_update_landing_page_cms(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get(route('admin.landing-page'))
            ->assertForbidden();

        $this->actingAs($user)
            ->put(route('admin.landing-page.update'), [])
            ->assertForbidden();
    }

    public function test_admin_can_open_landing_page_cms(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.landing-page'))
            ->assertOk()
            ->assertSee('Landing Page CMS');
    }

    public function test_cms_rejects_unsafe_urls(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);


        $response = $this->actingAs($admin)->put(route('admin.landing-page.update'), [
            'header.brand_name' => 'FAMAPI',
            'header.badge' => 'Gateway',
            'header.cta_text' => 'Get API Key',
            'header.cta_url' => 'javascript:alert(1)',
            'contact.title' => 'Help',
            'contact.description' => 'Support',
            'footer.text' => 'Footer',
            'footer.copyright' => 'Copyright',
        ]);

        $response->assertSessionHasErrors('header.cta_url');
    }
}
