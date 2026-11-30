<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontAndAdminTest extends TestCase
{
    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Lolucloud');
        $response->assertSee('CS Networking Specialist');
        $response->assertSee('Salis IT Consulting');
        $response->assertSee('Pillar 1: Proactive Management');
        $response->assertSee('Pillar 2: Essential Cybersecurity');
        $response->assertSee('Pillar 3: Disaster Recovery and Business Continuity');
    }

    public function test_services_page_loads_successfully(): void
    {
        $response = $this->get('/services');
        $response->assertStatus(200);
        $response->assertSee('Cloud Infrastructure & Managed Hosting');
    }

    public function test_service_detail_page_loads_successfully(): void
    {
        $response = $this->get('/services/cloud-infrastructure-managed-hosting');
        $response->assertStatus(200);
        $response->assertSee('High-Availability');
    }

    public function test_portfolio_page_loads_successfully(): void
    {
        $response = $this->get('/portfolio');
        $response->assertStatus(200);
        $response->assertSee('Case Studies');
    }

    public function test_contact_page_loads_successfully(): void
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);
        $response->assertSee('Consult an Enterprise Architect');
    }

    public function test_language_switch_route(): void
    {
        $response = $this->get('/lang/tet');
        $response->assertRedirect();
        $this->assertEquals('tet', session('locale'));
    }

    public function test_admin_login_redirects_unauthenticated(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_dashboard_loads_for_authenticated_admin(): void
    {
        $user = User::where('email', 'admin@lolucloud.com')->first();
        $response = $this->actingAs($user)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Executive Dashboard Overview');
    }

    public function test_live_chat_init_endpoint(): void
    {
        $response = $this->postJson('/api/chat/init', [
            'name' => 'Test Visitor',
            'locale' => 'en',
            'department' => 'cloud'
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'session_token',
            'conversation',
            'messages'
        ]);
    }
}
