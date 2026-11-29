<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserViewSetting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationAndThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_locale_is_spanish_and_default_theme_is_dark(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('<html lang="es" class="dark" data-theme="dark">', false)
            ->assertSee('Explorar Cursos ML')
            ->assertSee('$store.theme.toggle()', false)
            ->assertSee(route('locale.switch', 'en'))
            ->assertSee(route('locale.switch', 'fr'))
            ->assertSee(route('locale.switch', 'ca'))
            ->assertSee(route('locale.switch', 'de'));
    }

    public function test_user_can_switch_between_all_supported_locales_and_translations_render(): void
    {
        $this->seed(DatabaseSeeder::class);

        $expectations = [
            'en' => [
                'home' => 'Explore ML Courses',
                'courses' => 'Machine Learning Courses',
                'plans' => 'Flexible plans for your AI career',
                'about' => 'Our Mission',
                'contact' => 'Contact Tensor Academy',
                'login' => 'Sign in to Tensor Academy',
            ],
            'fr' => [
                'home' => 'Explorer les cours ML',
                'courses' => 'Cours de Machine Learning',
                'plans' => 'Des offres flexibles pour votre carrière en IA',
                'about' => 'Notre mission',
                'contact' => 'Contacter Tensor Academy',
                'login' => 'Accéder à Tensor Academy',
            ],
            'ca' => [
                'home' => 'Explorar cursos ML',
                'courses' => 'Cursos de Machine Learning',
                'plans' => 'Plans flexibles per a la teva carrera en IA',
                'about' => 'La nostra missió',
                'contact' => 'Contacta amb Tensor Academy',
                'login' => 'Accedeix a Tensor Academy',
            ],
            'de' => [
                'home' => 'ML-Kurse entdecken',
                'courses' => 'Machine-Learning-Kurse',
                'plans' => 'Flexible Pläne für deine KI-Karriere',
                'about' => 'Unsere Mission',
                'contact' => 'Tensor Academy kontaktieren',
                'login' => 'Bei Tensor Academy anmelden',
            ],
            'es' => [
                'home' => 'Explorar Cursos ML',
                'courses' => 'Cursos de Machine Learning',
                'plans' => 'Planes flexibles para tu carrera en IA',
                'about' => 'Nuestra Misión',
                'contact' => 'Contacta con Tensor Academy',
                'login' => 'Accede a Tensor Academy',
            ],
        ];

        foreach ($expectations as $locale => $copy) {
            $switch = $this->from(route('home'))
                ->get(route('locale.switch', $locale));

            $switch->assertRedirect(route('home'))
                ->assertSessionHas('locale', $locale)
                ->assertCookie('tensor_locale', $locale);

            $this->get(route('home'))
                ->assertOk()
                ->assertSee("<html lang=\"{$locale}\"", false)
                ->assertSee($copy['home']);

            $this->get(route('courses.index'))
                ->assertOk()
                ->assertSee($copy['courses']);

            $this->get(route('plans'))
                ->assertOk()
                ->assertSee($copy['plans']);

            $this->get(route('about'))
                ->assertOk()
                ->assertSee($copy['about']);

            $this->get(route('contactUs.index'))
                ->assertOk()
                ->assertSee($copy['contact']);

            $this->get(route('login'))
                ->assertOk()
                ->assertSee($copy['login']);
        }
    }

    public function test_unsupported_locale_returns_404(): void
    {
        $this->get('/locale/pt')->assertNotFound();
        $this->get('/locale/it')->assertNotFound();
    }

    public function test_all_main_public_and_admin_views_render_cleanly_in_every_locale(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@tensoracademy.ai')->firstOrFail();

        $publicRoutes = [
            route('home'),
            route('courses.index'),
            route('categories.index'),
            route('teams.index'),
            route('games.index'),
            route('results.index'),
            route('players.index'),
            route('plans'),
            route('about'),
            route('contactUs.index'),
            route('sites'),
            route('login'),
            route('register'),
        ];

        $adminRoutes = [
            route('dashboard'),
            route('admin.dashboard'),
            route('admin.views.index'),
            route('admin.users.index'),
            route('admin.content.index'),
            route('payments.index'),
        ];

        foreach (['es', 'en', 'fr', 'ca', 'de'] as $locale) {
            $this->app['auth']->forgetGuards();
            $this->withSession(['locale' => $locale]);

            foreach ($publicRoutes as $url) {
                $this->get($url)->assertOk();
            }

            foreach ($adminRoutes as $url) {
                $this->actingAs($admin)->get($url)->assertOk();
            }
        }
    }

    public function test_light_and_dark_theme_cookie_persists_html_class_and_toggle_controls(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="es" class="dark" data-theme="dark">', false);

        $this->withUnencryptedCookie('tensor_theme', 'light')
            ->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="es" class="light" data-theme="light">', false);

        $this->withUnencryptedCookie('tensor_theme', 'invalid')
            ->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="es" class="dark" data-theme="dark">', false);
    }

    public function test_translation_json_files_have_complete_key_coverage_and_valid_placeholders(): void
    {
        $compiler = app('blade.compiler');
        $extractedKeys = [];

        $extractFromPhp = function (string $php) use (&$extractedKeys): void {
            $tokens = token_get_all($php);
            $count = count($tokens);
            for ($i = 0; $i < $count; $i++) {
                $t = $tokens[$i];
                if (is_array($t) && $t[0] === T_STRING && $t[1] === '__') {
                    $j = $i + 1;
                    while ($j < $count && is_array($tokens[$j]) && $tokens[$j][0] === T_WHITESPACE) {
                        $j++;
                    }
                    if ($j < $count && $tokens[$j] === '(') {
                        $k = $j + 1;
                        while ($k < $count && is_array($tokens[$k]) && $tokens[$k][0] === T_WHITESPACE) {
                            $k++;
                        }
                        if ($k < $count && is_array($tokens[$k]) && $tokens[$k][0] === T_CONSTANT_ENCAPSED_STRING) {
                            $raw = $tokens[$k][1];
                            $quote = $raw[0];
                            $inner = substr($raw, 1, -1);
                            $val = $quote === "'"
                                ? str_replace(["\\'", '\\\\'], ["'", '\\'], $inner)
                                : stripcslashes($inner);
                            $extractedKeys[$val] = true;
                        }
                    }
                }
            }
        };

        foreach ([app_path(), resource_path('views')] as $dir) {
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir));
            foreach ($it as $file) {
                if (! $file->isFile() || $file->getExtension() !== 'php') {
                    continue;
                }
                $content = file_get_contents($file->getPathname());
                if (str_ends_with($file->getPathname(), '.blade.php')) {
                    $content = $compiler->compileString($content);
                }
                $extractFromPhp($content);
            }
        }

        foreach (UserViewSetting::defaultDefinitions() as $def) {
            $extractedKeys[$def['name']] = true;
            $extractedKeys[$def['description']] = true;
        }

        $requiredKeys = array_keys($extractedKeys);

        foreach (['en', 'fr', 'ca', 'de'] as $locale) {
            $path = lang_path("{$locale}.json");
            $this->assertFileExists($path);
            $translations = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

            foreach ($requiredKeys as $key) {
                $this->assertArrayHasKey($key, $translations, "Missing key '{$key}' in lang/{$locale}.json");
                $this->assertNotSame('', trim((string) $translations[$key]), "Empty value for '{$key}' in lang/{$locale}.json");

                preg_match_all('/:[a-zA-Z_][a-zA-Z0-9_]*/', $key, $keyMatches);
                preg_match_all('/:[a-zA-Z_][a-zA-Z0-9_]*/', (string) $translations[$key], $valMatches);
                $kParams = $keyMatches[0];
                $vParams = $valMatches[0];
                sort($kParams);
                sort($vParams);
                $this->assertSame($kParams, $vParams, "Placeholder mismatch for '{$key}' in lang/{$locale}.json");
            }
        }
    }
}
