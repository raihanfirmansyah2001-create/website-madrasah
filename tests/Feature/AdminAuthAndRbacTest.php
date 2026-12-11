<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_with_valid_credentials_and_logout(): void
    {
        $this->post(route('admin.login.attempt'), [
            'email' => 'admin@madrasahalhikmah.sch.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post(route('admin.login.attempt'), [
            'email' => 'admin@madrasahalhikmah.sch.id',
            'password' => 'AdminMadrasah2026!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertStatus(200);

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_role_permissions_are_enforced_strictly(): void
    {
        $humas = User::where('role', 'admin_humas')->firstOrFail();
        $ppdb = User::where('role', 'panitia_ppdb')->firstOrFail();
        $super = User::where('role', 'super_admin')->firstOrFail();

        // Admin Humas: allowed on posts/galleries, forbidden on PPDB & Settings/Users
        $this->actingAs($humas)->get(route('admin.posts.index'))->assertStatus(200);
        $this->actingAs($humas)->get(route('admin.ppdb.index'))->assertStatus(403);
        $this->actingAs($humas)->get(route('admin.users.index'))->assertStatus(403);
        $this->actingAs($humas)->get(route('admin.settings.index'))->assertStatus(403);

        // Panitia PPDB: allowed on PPDB, forbidden on posts & users
        $this->actingAs($ppdb)->get(route('admin.ppdb.index'))->assertStatus(200);
        $this->actingAs($ppdb)->get(route('admin.posts.index'))->assertStatus(403);
        $this->actingAs($ppdb)->get(route('admin.users.index'))->assertStatus(403);

        // Super Admin: allowed everywhere
        $this->actingAs($super)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($super)->get(route('admin.profile.index'))->assertStatus(200);
        $this->actingAs($super)->get(route('admin.pages.index'))->assertStatus(200);
        $this->actingAs($super)->get(route('admin.settings.index'))->assertStatus(200);
        $this->actingAs($super)->get(route('admin.users.index'))->assertStatus(200);
        $this->actingAs($super)->get(route('admin.logs.index'))->assertStatus(200);
    }
}
