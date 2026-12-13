<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_and_log_out(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'correct-password',
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'correct-password',
        ])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_editor_is_forbidden_from_user_management_by_policy(): void
    {
        $editor = User::factory()->create([
            'role' => User::ROLE_EDITOR,
        ]);

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_editor_can_manage_editorial_content_but_not_admin_only_modules(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $this->actingAs($editor)
            ->get(route('admin.posts.index', ['type' => 'news']))
            ->assertOk();

        $this->get(route('admin.posts.index', ['type' => 'announcement']))
            ->assertOk();

        $this->post(route('admin.posts.store', ['type' => 'announcement']), [
            'title' => 'Pengumuman Editor',
            'content' => 'Pengumuman dikelola editor.',
            'status' => 'draft',
        ])->assertRedirect(route('admin.posts.index', ['type' => 'announcement']));

        $this->assertDatabaseHas('posts', ['title' => 'Pengumuman Editor', 'type' => 'announcement', 'user_id' => $editor->id]);

        $this->get(route('admin.hero-slides.index'))
            ->assertForbidden();
    }

    public function test_admin_can_open_user_management(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Manajemen Pengguna');
    }

    public function test_login_is_limited_to_five_attempts_per_minute(): void
    {
        $email = 'throttle@example.test';
        RateLimiter::clear($email.'|127.0.0.1');

        foreach (range(1, 5) as $attempt) {
            $this->post(route('login.store'), [
                'email' => $email,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), [
            'email' => $email,
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_public_registration_route_does_not_exist(): void
    {
        $this->get('/register')->assertNotFound();
    }
}
