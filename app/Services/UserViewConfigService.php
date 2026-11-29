<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserViewSetting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class UserViewConfigService
{
    public const CACHE_KEY = 'user_view_settings.map';

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return Collection<string, UserViewSetting>
     */
    public function settingsMap(): Collection
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), function () {
            $defaults = collect(UserViewSetting::defaultDefinitions())
                ->mapWithKeys(fn (array $definition) => [
                    $definition['key'] => new UserViewSetting($definition),
                ]);

            try {
                if (! Schema::hasTable('user_view_settings')) {
                    return $defaults;
                }

                $stored = UserViewSetting::query()->get()->keyBy('key');

                return $defaults->map(fn (UserViewSetting $fallback, string $key) => $stored->get($key, $fallback));
            } catch (\Throwable) {
                return $defaults;
            }
        });
    }

    /**
     * @return Collection<int, UserViewSetting>
     */
    public function allSettings(): Collection
    {
        $order = collect(UserViewSetting::defaultDefinitions())->pluck('key')->flip();
        $beforeCount = UserViewSetting::query()->count();

        UserViewSetting::syncDefaults();

        $settings = UserViewSetting::with('updatedBy')->get()
            ->sortBy(fn (UserViewSetting $item) => $order->get($item->key, 999))
            ->values();

        if ($settings->count() !== $beforeCount) {
            $this->clearCache();
        }

        return $settings;
    }

    public function canAccess(string $key, ?User $user): bool
    {
        if ($user?->isAdmin()) {
            return true;
        }

        $setting = $this->settingsMap()->get($key);
        if (! $setting) {
            return true;
        }

        if (! $user) {
            return (bool) $setting->accessible_to_guests;
        }

        return (bool) $setting->accessible_to_users;
    }

    public function shouldPromptLogin(string $key, ?User $user): bool
    {
        if ($user !== null) {
            return false;
        }

        $setting = $this->settingsMap()->get($key);
        if (! $setting) {
            return false;
        }

        return ! $setting->accessible_to_guests && (bool) $setting->accessible_to_users;
    }

    public function isVisibleInNav(string $key, ?User $user): bool
    {
        $setting = $this->settingsMap()->get($key);
        if (! $setting) {
            return true;
        }

        if ($user?->isAdmin()) {
            return (bool) $setting->visible_in_nav;
        }

        return (bool) $setting->visible_in_nav && $this->canAccess($key, $user);
    }

    /**
     * @return array<int, array<string, string>>
     */
    public function navigationLinksFor(?User $user): array
    {
        $items = [
            ['key' => null, 'route' => 'home', 'match' => 'home', 'label' => 'Inicio'],
            ['key' => 'courses', 'route' => 'courses.index', 'match' => 'courses.*', 'label' => 'Cursos ML'],
            ['key' => 'categories', 'route' => 'categories.index', 'match' => 'categories.*', 'label' => 'Rutas'],
            ['key' => 'teams', 'route' => 'teams.index', 'match' => 'teams.*', 'label' => 'Equipos'],
            ['key' => 'games', 'route' => 'games.index', 'match' => 'games.*', 'label' => 'Competiciones'],
            ['key' => 'results', 'route' => 'results.index', 'match' => 'results.*', 'label' => 'Ranking'],
            ['key' => 'players', 'route' => 'players.index', 'match' => 'players.*', 'label' => 'Estudiantes'],
            ['key' => 'plans', 'route' => 'plans', 'match' => 'plans', 'label' => 'Planes'],
            ['key' => null, 'route' => 'about', 'match' => 'about', 'label' => 'Nosotros'],
            ['key' => null, 'route' => 'ourteam', 'match' => 'ourteam', 'label' => 'Fundador'],
            ['key' => 'contact', 'route' => 'contactUs.index', 'match' => 'contactUs.*', 'label' => 'Contacto'],
        ];

        return array_values(array_filter($items, function (array $item) use ($user): bool {
            if ($item['key'] === null) {
                return true;
            }

            return $this->isVisibleInNav($item['key'], $user);
        }));
    }
}
