<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    use HasFactory, HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'description',
        'models_submitted',
        'challenges_won',
        'accuracy_avg',
        'match_results',
        'score',
    ];

    protected function casts(): array
    {
        return [
            'accuracy_avg' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Team $team): void {
            if (empty($team->slug)) {
                $team->slug = static::uniqueSlug($team->name);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }
}
