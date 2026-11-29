<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class OAuthController extends Controller
{
    private const SUPPORTED_PROVIDERS = ['google', 'github'];

    public function redirect(string $provider): RedirectResponse
    {
        $provider = $this->validateProvider($provider);

        if (! $this->isProviderConfigured($provider)) {
            $envPrefix = strtoupper($provider);
            $fallbackRoute = Auth::check() ? 'dashboard' : 'login';

            return redirect()->route($fallbackRoute)->withErrors([
                'oauth' => __('El proveedor OAuth2 :provider aún no tiene credenciales configuradas (:prefix_CLIENT_ID y :prefix_CLIENT_SECRET en .env).', [
                    'provider' => ucfirst($provider),
                    'prefix' => $envPrefix,
                ]),
            ]);
        }

        $driver = Socialite::driver($provider);

        if ($provider === 'google') {
            $driver->scopes(['openid', 'profile', 'email'])
                ->with(['prompt' => 'select_account']);
        } elseif ($provider === 'github') {
            $driver->scopes(['read:user', 'user:email']);
        }

        return $driver->redirect();
    }

    public function callback(Request $request, string $provider): RedirectResponse
    {
        $provider = $this->validateProvider($provider);
        $fallbackRoute = Auth::check() ? 'dashboard' : 'login';

        try {
            $oauthUser = Socialite::driver($provider)->user();
        } catch (InvalidStateException $e) {
            Log::warning("OAuth2 invalid state for {$provider}", ['error' => $e->getMessage()]);

            return redirect()->route($fallbackRoute)->withErrors([
                'oauth' => __('La sesión de autorización OAuth2 expiró o el dominio no coincide con APP_URL (usa http://127.0.0.1:8000). Inténtalo de nuevo.'),
            ]);
        } catch (\Throwable $e) {
            Log::error("OAuth2 callback failed for {$provider}", ['error' => $e->getMessage()]);

            return redirect()->route($fallbackRoute)->withErrors([
                'oauth' => __('No se pudo completar la autenticación con :provider. Verifica las credenciales y la Redirect URI.', ['provider' => ucfirst($provider)]),
            ]);
        }

        $providerId = (string) $oauthUser->getId();
        $email = $oauthUser->getEmail();

        if (empty($email)) {
            return redirect()->route($fallbackRoute)->withErrors([
                'oauth' => __('Tu cuenta de :provider no compartió un correo electrónico verificado.', ['provider' => ucfirst($provider)]),
            ]);
        }

        $email = Str::lower($email);

        $oauthData = [
            'oauth_provider' => $provider,
            'oauth_provider_id' => $providerId,
            'oauth_token' => $oauthUser->token ?? null,
            'oauth_refresh_token' => $oauthUser->refreshToken ?? null,
            'avatar' => $oauthUser->getAvatar(),
        ];

        // If already authenticated, link this OAuth2 provider to the current account safely
        if (Auth::check()) {
            $currentUser = $request->user();

            $conflict = User::where('oauth_provider', $provider)
                ->where('oauth_provider_id', $providerId)
                ->where('id', '!=', $currentUser->id)
                ->exists();

            if ($conflict) {
                return redirect()->route('dashboard')->withErrors([
                    'oauth' => __('Esa cuenta de :provider ya está vinculada a otro usuario.', ['provider' => ucfirst($provider)]),
                ]);
            }

            $currentUser->fill($oauthData);
            if (! $currentUser->hasConfirmedEmail() && Str::lower($currentUser->email) === $email) {
                $currentUser->forceFill(['email_verified_at' => now()]);
            }
            $currentUser->save();

            return redirect()->route('dashboard')
                ->with('success', __('Cuenta de :provider vinculada correctamente vía OAuth2.', ['provider' => ucfirst($provider)]));
        }

        // Guest login or registration via OAuth2
        $user = User::where('oauth_provider', $provider)
            ->where('oauth_provider_id', $providerId)
            ->first();

        if (! $user) {
            $user = User::where('email', $email)->first();

            // Anyone could have registered this address: never merge into an unverified
            // account, or its creator's password and sessions would keep working.
            if ($user && ! $user->hasConfirmedEmail()) {
                return redirect()->route('login')->withErrors([
                    'oauth' => __('Ya existe una cuenta con este correo sin verificar. Inicia sesión con tu contraseña y vincula :provider desde tu panel.', ['provider' => ucfirst($provider)]),
                ]);
            }
        }

        if ($user) {
            $user->fill($oauthData);
            if (! $user->hasConfirmedEmail() && Str::lower($user->email) === $email) {
                $user->forceFill(['email_verified_at' => now()]);
            }
            $user->save();
        } else {
            $user = User::create(array_merge([
                'name' => $oauthUser->getName() ?: $oauthUser->getNickname() ?: Str::before($email, '@'),
                'email' => $email,
                'role' => 'student',
                'password' => null,
            ], $oauthData));
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', __('Autenticado con :provider vía OAuth2. ¡Bienvenido a Tensor Academy!', ['provider' => ucfirst($provider)]));
    }

    public function unlink(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->oauth_provider) {
            return redirect()->route('dashboard');
        }

        if (empty($user->password)) {
            return redirect()->route('dashboard')->withErrors([
                'oauth' => __('Primero debes establecer una contraseña local antes de desvincular tu cuenta OAuth2.'),
            ]);
        }

        $providerName = ucfirst($user->oauth_provider);

        $user->forceFill([
            'oauth_provider' => null,
            'oauth_provider_id' => null,
            'oauth_token' => null,
            'oauth_refresh_token' => null,
        ])->save();

        return redirect()->route('dashboard')
            ->with('success', __('Cuenta de :provider desvinculada correctamente.', ['provider' => $providerName]));
    }

    private function validateProvider(string $provider): string
    {
        $provider = Str::lower($provider);
        abort_unless(in_array($provider, self::SUPPORTED_PROVIDERS, true), 404);

        return $provider;
    }

    private function isProviderConfigured(string $provider): bool
    {
        return filled(config("services.{$provider}.client_id"))
            && filled(config("services.{$provider}.client_secret"));
    }
}
