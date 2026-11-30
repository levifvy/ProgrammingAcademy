<?php

namespace App\Models;

use App\Services\CourseAccessService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_STUDENT = 'student';

    public const ROLES = [self::ROLE_STUDENT, self::ROLE_ADMIN];

    protected $fillable = [
        'name',
        'email',
        'role',
        'avatar',
        'password',
        'oauth_provider',
        'oauth_provider_id',
        'oauth_token',
        'oauth_refresh_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'oauth_token',
        'oauth_refresh_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'oauth_token' => 'encrypted',
            'oauth_refresh_token' => 'encrypted',
        ];
    }

    protected function name(): Attribute
    {
        return new Attribute(
            get: fn (?string $value) => $value ? mb_convert_case($value, MB_CASE_TITLE, 'UTF-8') : '',
            set: fn (?string $value) => $value ? mb_strtolower(trim($value)) : ''
        );
    }

    /**
     * Records matched only by email (e.g. guest purchases) may be claimed
     * only once the user has proven they control that address.
     */
    public function hasConfirmedEmail(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isStudent(): bool
    {
        return $this->role !== self::ROLE_ADMIN;
    }

    public function roleLabel(): string
    {
        return $this->isAdmin() ? __('Administrador') : __('Usuario común');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(UserImage::class)->latest();
    }

    public function avatarUrl(): ?string
    {
        if (empty($this->avatar)) {
            return null;
        }

        if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
            return $this->avatar;
        }

        return asset('storage/'.ltrim($this->avatar, '/'));
    }

    public function hasLocalAvatar(): bool
    {
        return ! empty($this->avatar)
            && ! str_starts_with($this->avatar, 'http://')
            && ! str_starts_with($this->avatar, 'https://');
    }

    public function hasPaidAccessToCourse(Course $course): bool
    {
        return app(CourseAccessService::class)->canViewContent($this, $course);
    }

    public function hasActivePaidPlan(): bool
    {
        return $this->isAdmin() || app(CourseAccessService::class)->hasGlobalPaidPlan($this);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials ?: 'TA';
    }
}
