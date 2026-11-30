<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    /**
     * Different names can produce the same slug ("C" / "C++") or none at all ("+++").
     */
    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($name), 240, '') ?: Str::slug(class_basename(static::class));
        $slug = $base;

        // "create" would be shadowed by the /create admin routes
        for ($suffix = 2; $slug === 'create' || static::slugIsTaken($slug, $ignoreId); $suffix++) {
            $slug = "{$base}-{$suffix}";
        }

        return $slug;
    }

    private static function slugIsTaken(string $slug, ?int $ignoreId): bool
    {
        return static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();
    }
}
