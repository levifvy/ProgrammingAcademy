<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class OAuth2AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_protected_routes(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('courses.create'))->assertRedirect(route('login'));
        $this->get(route('categories.create'))->assertRedirect(route('login'));
        $this->get(route('teams.create'))->assertRedirect(route('login'));
    }

    public function test_user_can_register_login_and_logout_with_email_and_password(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Ada Lovelace',
            'email' => 'ada@tensoracademy.ai',
            'password' => 'Tensor2026',
            'password_confirmation' => 'Tensor2026',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'ada@tensoracademy.ai',
            'role' => 'student',
        ]);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => 'ada@tensoracademy.ai',
            'password' => 'Tensor2026',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_oauth2_google_callback_creates_and_authenticates_user(): void
    {
        $abstractUser = Mockery::mock(SocialiteUser::class);
        $abstractUser->token = 'google-access-token-123';
        $abstractUser->refreshToken = 'google-refresh-token-456';
        $abstractUser->shouldReceive('getId')->andReturn('google-uid-999');
        $abstractUser->shouldReceive('getName')->andReturn('Geoffrey Hinton');
        $abstractUser->shouldReceive('getEmail')->andReturn('hinton@tensoracademy.ai');
        $abstractUser->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.png');

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($abstractUser);

        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);

        $this->get(route('oauth.callback', 'google'))
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();

        $user = User::where('email', 'hinton@tensoracademy.ai')->firstOrFail();
        $this->assertSame('google', $user->oauth_provider);
        $this->assertSame('google-uid-999', $user->oauth_provider_id);
        $this->assertSame('google-access-token-123', $user->oauth_token);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_oauth2_github_links_to_existing_verified_account_by_email(): void
    {
        $existing = User::create([
            'name' => 'Yann LeCun',
            'email' => 'yann@tensoracademy.ai',
            'password' => 'SecretPass123',
            'role' => 'student',
        ]);
        $existing->forceFill(['email_verified_at' => now()])->save();

        $abstractUser = Mockery::mock(SocialiteUser::class);
        $abstractUser->token = 'gh-token-abc';
        $abstractUser->refreshToken = null;
        $abstractUser->shouldReceive('getId')->andReturn('gh-777');
        $abstractUser->shouldReceive('getName')->andReturn('Yann LeCun');
        $abstractUser->shouldReceive('getEmail')->andReturn('yann@tensoracademy.ai');
        $abstractUser->shouldReceive('getAvatar')->andReturn('https://avatars.githubusercontent.com/u/777');

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($abstractUser);

        Socialite::shouldReceive('driver')->with('github')->once()->andReturn($provider);

        $this->get(route('oauth.callback', 'github'))
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($existing->fresh());
        $this->assertSame(1, User::where('email', 'yann@tensoracademy.ai')->count());
        $this->assertSame('github', $existing->fresh()->oauth_provider);
    }

    public function test_configured_oauth_providers_redirect_with_expected_scopes_and_params(): void
    {
        config([
            'services.google.client_id' => 'test-google-id',
            'services.google.client_secret' => 'test-google-secret',
            'services.google.redirect' => 'http://127.0.0.1:8000/auth/google/callback',
            'services.github.client_id' => 'test-github-id',
            'services.github.client_secret' => 'test-github-secret',
            'services.github.redirect' => 'http://127.0.0.1:8000/auth/github/callback',
        ]);

        $googleRes = $this->get(route('oauth.redirect', 'google'));
        $googleRes->assertStatus(302);
        $googleUrl = $googleRes->headers->get('Location');
        $this->assertStringContainsString('accounts.google.com', $googleUrl);
        $this->assertStringContainsString('prompt=select_account', $googleUrl);
        $this->assertStringContainsString('openid', $googleUrl);

        $githubRes = $this->get(route('oauth.redirect', 'github'));
        $githubRes->assertStatus(302);
        $githubUrl = $githubRes->headers->get('Location');
        $this->assertStringContainsString('github.com/login/oauth/authorize', $githubUrl);
        $this->assertStringContainsString('read%3Auser', $githubUrl);
        $this->assertStringContainsString('user%3Aemail', $githubUrl);
    }

    public function test_authenticated_user_can_link_oauth_provider_and_rejects_conflicts(): void
    {
        $user = User::create([
            'name' => 'Fei-Fei Li',
            'email' => 'feifei@tensoracademy.ai',
            'password' => 'TensorPass2026',
            'role' => 'student',
        ]);

        $otherUser = User::create([
            'name' => 'Other User',
            'email' => 'other@tensoracademy.ai',
            'password' => 'TensorPass2026',
            'role' => 'student',
            'oauth_provider' => 'github',
            'oauth_provider_id' => 'gh-taken-123',
        ]);

        // Conflict when provider_id belongs to another user
        $conflictUser = Mockery::mock(SocialiteUser::class);
        $conflictUser->token = 'tok-1';
        $conflictUser->refreshToken = null;
        $conflictUser->shouldReceive('getId')->andReturn($otherUser->oauth_provider_id);
        $conflictUser->shouldReceive('getEmail')->andReturn('other@tensoracademy.ai');
        $conflictUser->shouldReceive('getAvatar')->andReturn(null);

        $conflictProvider = Mockery::mock(Provider::class);
        $conflictProvider->shouldReceive('user')->once()->andReturn($conflictUser);
        Socialite::shouldReceive('driver')->with('github')->once()->andReturn($conflictProvider);

        $this->actingAs($user)
            ->get(route('oauth.callback', 'github'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('oauth');

        $this->assertNull($user->fresh()->oauth_provider);

        // Successful linking with unique provider_id
        $validUser = Mockery::mock(SocialiteUser::class);
        $validUser->token = 'tok-2';
        $validUser->refreshToken = 'ref-2';
        $validUser->shouldReceive('getId')->andReturn('google-unique-555');
        $validUser->shouldReceive('getEmail')->andReturn('feifei@tensoracademy.ai');
        $validUser->shouldReceive('getAvatar')->andReturn('https://example.com/feifei.png');

        $googleProvider = Mockery::mock(Provider::class);
        $googleProvider->shouldReceive('user')->once()->andReturn($validUser);
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($googleProvider);

        $this->actingAs($user)
            ->get(route('oauth.callback', 'google'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasNoErrors();

        $this->assertSame('google', $user->fresh()->oauth_provider);
        $this->assertSame('google-unique-555', $user->fresh()->oauth_provider_id);
    }

    public function test_oauth_only_user_cannot_unlink_without_local_password_and_can_unlink_after_setting_one(): void
    {
        $oauthUser = User::create([
            'name' => 'Andrej Karpathy',
            'email' => 'andrej@tensoracademy.ai',
            'role' => 'student',
            'password' => null,
            'oauth_provider' => 'github',
            'oauth_provider_id' => 'gh-karpathy-1',
            'oauth_token' => 'secret-tok',
        ]);

        // Blocked when password is null
        $this->actingAs($oauthUser)
            ->delete(route('oauth.unlink'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('oauth');

        $this->assertSame('github', $oauthUser->fresh()->oauth_provider);

        // Set local password
        $this->actingAs($oauthUser)
            ->put(route('password.update'), [
                'password' => 'Karpathy2026',
                'password_confirmation' => 'Karpathy2026',
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasNoErrors();

        $this->assertNotEmpty($oauthUser->fresh()->password);

        // Now unlink succeeds
        $this->actingAs($oauthUser->fresh())
            ->delete(route('oauth.unlink'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasNoErrors();

        $fresh = $oauthUser->fresh();
        $this->assertNull($fresh->oauth_provider);
        $this->assertNull($fresh->oauth_provider_id);
        $this->assertNull($fresh->oauth_token);
    }

    public function test_unsupported_oauth_provider_returns_404(): void
    {
        $this->get('/auth/facebook/redirect')->assertNotFound();
    }

    public function test_unconfigured_oauth_provider_redirects_gracefully_to_login(): void
    {
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);

        $this->get(route('oauth.redirect', 'google'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('oauth');
    }
}
