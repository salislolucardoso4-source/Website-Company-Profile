<?php

namespace Tests\Feature;

use App\Models\TeamMember;
use App\Models\User;
use Tests\TestCase;

class TeamTest extends TestCase
{
    public function test_home_page_displays_team_section(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Leadership & Certified Specialists');
        $response->assertSee('Eng. José Manuel da Silva');
    }

    public function test_team_page_loads_successfully(): void
    {
        $response = $this->get('/team');
        $response->assertStatus(200);
        $response->assertSee('The Engineers & Leaders Powering Your Cloud');
        $response->assertSee('Eng. José Manuel da Silva');
        $response->assertSee('Eng. Maria Madalena Freitas, CISSP');
        $response->assertSee('Dr. Paulo Guterres, Ph.D.');
    }

    public function test_admin_teams_index_requires_auth(): void
    {
        $response = $this->get('/admin/teams');
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_teams_index_loads_for_admin(): void
    {
        $user = User::where('email', 'admin@lolucloud.com')->first();
        if (!$user) {
            $user = User::factory()->create(['role' => 'superadmin']);
        }

        $response = $this->actingAs($user)->get('/admin/teams');
        $response->assertStatus(200);
        $response->assertSee('Team Members');
        $response->assertSee('Eng. José Manuel da Silva');
    }

    public function test_admin_can_create_team_member(): void
    {
        $user = User::where('email', 'admin@lolucloud.com')->first();
        if (!$user) {
            $user = User::factory()->create(['role' => 'superadmin']);
        }

        $data = [
            'name' => 'Eng. Afonso Soares',
            'department' => 'Software Engineering',
            'role_en' => 'Senior DevOps & Kubernetes Engineer',
            'bio_en' => 'Specializes in GitOps, CI/CD pipelines, and cloud automation.',
            'email' => 'afonso.soares@lolucloud.com',
            'linkedin_url' => 'https://linkedin.com/in/afonso',
            'sort_order' => 10,
            'is_published' => '1',
        ];

        $response = $this->actingAs($user)->post('/admin/teams', $data);
        $response->assertRedirect(route('admin.teams.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('team_members', [
            'name' => 'Eng. Afonso Soares',
            'email' => 'afonso.soares@lolucloud.com',
        ]);
    }

    public function test_admin_can_update_team_member(): void
    {
        $user = User::where('email', 'admin@lolucloud.com')->first();
        if (!$user) {
            $user = User::factory()->create(['role' => 'superadmin']);
        }

        $member = TeamMember::where('name', 'Eng. Afonso Soares')->first();
        if (!$member) {
            $member = TeamMember::first();
        }

        $data = [
            'name' => $member->name,
            'department' => 'Executive Leadership',
            'role_en' => 'Principal Systems Architect',
            'sort_order' => 1,
            'is_published' => '1',
        ];

        $response = $this->actingAs($user)->put("/admin/teams/{$member->id}", $data);
        $response->assertRedirect(route('admin.teams.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('team_members', [
            'id' => $member->id,
            'role_en' => 'Principal Systems Architect',
        ]);
    }

    public function test_admin_can_delete_team_member(): void
    {
        $user = User::where('email', 'admin@lolucloud.com')->first();
        if (!$user) {
            $user = User::factory()->create(['role' => 'superadmin']);
        }

        $member = TeamMember::where('name', 'Eng. Afonso Soares')->first();
        if ($member) {
            $response = $this->actingAs($user)->delete("/admin/teams/{$member->id}");
            $response->assertRedirect(route('admin.teams.index'));
            $response->assertSessionHas('success');

            $this->assertDatabaseMissing('team_members', [
                'id' => $member->id,
            ]);
        }
    }
}
