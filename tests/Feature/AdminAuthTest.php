<?php

namespace Tests\Feature;

use App\Livewire\Admin\Auth\Login;
use App\Livewire\Admin\Auth\ResetPassword;
use App\Livewire\Admin\Team;
use App\Models\User;
use App\Notifications\TeamInvitation;
use App\Support\LandingContent;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    public function test_admin_pages_need_a_signed_in_user(): void
    {
        foreach (['/admin', '/admin/enquiries', '/admin/progress', '/admin/landing', '/admin/landing/faqs', '/admin/company', '/admin/team', '/admin/account'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
    }

    public function test_every_admin_page_opens_for_a_signed_in_user(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['/admin', '/admin/enquiries', '/admin/progress', '/admin/progress/1', '/admin/landing', '/admin/company', '/admin/team', '/admin/account'] as $url) {
            $this->get($url)->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        }

        foreach (array_keys(LandingContent::sections()) as $section) {
            $this->get("/admin/landing/{$section}")->assertOk();
        }
    }

    public function test_sign_in_and_out(): void
    {
        $user = User::factory()->create(['email' => 'hafiz@example.com', 'password' => 'correct-horse-battery']);

        $this->get('/admin/login')->assertOk()->assertSee('Sign in to admin');

        Livewire::test(Login::class)
            ->set('email', 'hafiz@example.com')
            ->set('password', 'correct-horse-battery')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected_and_attempts_are_limited(): void
    {
        User::factory()->create(['email' => 'hafiz@example.com']);

        for ($i = 0; $i < 5; $i++) {
            Livewire::test(Login::class)->set('email', 'hafiz@example.com')->set('password', 'wrong')
                ->call('login')->assertHasErrors('email');
        }

        Livewire::test(Login::class)->set('email', 'hafiz@example.com')->set('password', 'wrong')
            ->call('login')->assertSee('Too many attempts');

        $this->assertGuest();
    }

    public function test_invited_member_sets_a_password_and_signs_in(): void
    {
        Notification::fake();
        $this->actingAs(User::factory()->create(['name' => 'Hafiz']));

        Livewire::test(Team::class)
            ->set('name', 'Aisyah Rahman')
            ->set('email', 'Aisyah@Example.com')
            ->call('invite')
            ->assertHasNoErrors()
            ->assertSet('inviteEmailed', true);

        $invited = User::where('email', 'aisyah@example.com')->firstOrFail();
        $this->assertTrue($invited->isPending());

        $token = null;
        Notification::assertSentTo($invited, TeamInvitation::class, function ($n) use (&$token) {
            $token = $n->token;

            return $n->invitedBy === 'Hafiz';
        });

        // The invitation link still works after the normal 60-minute reset window.
        $this->travel(3)->days();
        auth()->logout();

        $this->get(route('password.reset', ['token' => $token, 'email' => $invited->email, 'invite' => 1]))
            ->assertOk()->assertSee('Welcome! Set your password');

        Livewire::withQueryParams(['email' => $invited->email, 'invite' => 1])
            ->test(ResetPassword::class, ['token' => $token])
            ->set('password', 'a-long-new-password')
            ->set('password_confirmation', 'a-long-new-password')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect('/admin');

        $this->assertFalse($invited->fresh()->isPending());
        $this->assertAuthenticatedAs($invited->fresh());
    }

    public function test_reset_links_expire_after_an_hour_for_existing_members(): void
    {
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);
        $this->travel(2)->hours();

        Livewire::withQueryParams(['email' => $user->email])
            ->test(ResetPassword::class, ['token' => $token])
            ->set('password', 'a-long-new-password')
            ->set('password_confirmation', 'a-long-new-password')
            ->call('save')
            ->assertHasErrors('email');

        $this->assertGuest();
    }

    public function test_you_cannot_remove_yourself_but_can_remove_others(): void
    {
        $me = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($me);

        Livewire::test(Team::class)->call('remove', $me->id);
        $this->assertModelExists($me);

        Livewire::test(Team::class)->call('remove', $other->id);
        $this->assertModelMissing($other);
    }

    public function test_admin_create_command_makes_a_verified_account(): void
    {
        $this->artisan('admin:create', ['--name' => 'Hafiz', '--email' => 'Hafiz@Example.com'])
            ->expectsQuestion('Password', 'a-long-password')
            ->assertSuccessful();

        $user = User::where('email', 'hafiz@example.com')->firstOrFail();
        $this->assertFalse($user->isPending());
    }
}
