<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserViewSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'name',
        'route_name',
        'description',
        'visible_in_nav',
        'accessible_to_guests',
        'accessible_to_users',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'visible_in_nav' => 'boolean',
            'accessible_to_guests' => 'boolean',
            'accessible_to_users' => 'boolean',
        ];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function defaultDefinitions(): array
    {
        return [
            [
                'key' => 'courses',
                'name' => 'Cursos ML',
                'route_name' => 'courses.index',
                'description' => 'Catálogo completo de cursos de Machine Learning, filtros e inscripciones.',
                'visible_in_nav' => true,
                'accessible_to_guests' => true,
                'accessible_to_users' => true,
            ],
            [
                'key' => 'categories',
                'name' => 'Rutas',
                'route_name' => 'categories.index',
                'description' => 'Rutas de especialización e itinerarios formativos en Inteligencia Artificial.',
                'visible_in_nav' => true,
                'accessible_to_guests' => true,
                'accessible_to_users' => true,
            ],
            [
                'key' => 'teams',
                'name' => 'Equipos',
                'route_name' => 'teams.index',
                'description' => 'Comunidad de equipos de investigación ML y sus métricas.',
                'visible_in_nav' => true,
                'accessible_to_guests' => true,
                'accessible_to_users' => true,
            ],
            [
                'key' => 'games',
                'name' => 'Competiciones',
                'route_name' => 'games.index',
                'description' => 'Benchmarks y competiciones técnicas entre equipos de Tensor Academy.',
                'visible_in_nav' => true,
                'accessible_to_guests' => true,
                'accessible_to_users' => true,
            ],
            [
                'key' => 'results',
                'name' => 'Ranking',
                'route_name' => 'results.index',
                'description' => 'Leaderboard global con precisión media, retos ganados y puntuaciones.',
                'visible_in_nav' => true,
                'accessible_to_guests' => true,
                'accessible_to_users' => true,
            ],
            [
                'key' => 'players',
                'name' => 'Estudiantes',
                'route_name' => 'players.index',
                'description' => 'Directorio público de estudiantes y perfiles de comunidad.',
                'visible_in_nav' => false,
                'accessible_to_guests' => true,
                'accessible_to_users' => true,
            ],
            [
                'key' => 'plans',
                'name' => 'Planes',
                'route_name' => 'plans',
                'description' => 'Página de suscripciones Pro Mensual y Anual con Stripe Simulator.',
                'visible_in_nav' => true,
                'accessible_to_guests' => true,
                'accessible_to_users' => true,
            ],
            [
                'key' => 'contact',
                'name' => 'Contacto',
                'route_name' => 'contactUs.index',
                'description' => 'Formulario de contacto y soporte académico para visitantes y alumnos.',
                'visible_in_nav' => true,
                'accessible_to_guests' => true,
                'accessible_to_users' => true,
            ],
        ];
    }

    public static function syncDefaults(): void
    {
        foreach (static::defaultDefinitions() as $definition) {
            static::firstOrCreate(
                ['key' => $definition['key']],
                $definition
            );
        }
    }
}
