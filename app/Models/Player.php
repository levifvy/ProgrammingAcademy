<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'last_name',
        'email',
        'age',
        'image',
        'position',
        'nif',
        'team_id',
        'course_id',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->name} {$this->last_name}");
    }

    public function imageUrl(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'img/')) {
            return asset($this->image);
        }

        return asset('storage/' . ltrim($this->image, '/'));
    }

    public function initials(): string
    {
        $parts = array_filter([trim((string) $this->name), trim((string) $this->last_name)]);
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials ?: 'ML';
    }

    /**
     * Collect all thumbnails associated with this student (profile photo, linked user avatar, and uploaded gallery).
     *
     * @return array<int, array{url: string, title: string, meta: string, type: string}>
     */
    public function galleryThumbnails(): array
    {
        $items = [];
        $seenUrls = [];

        $addItem = function (?string $url, string $title, string $meta, string $type) use (&$items, &$seenUrls): void {
            if (empty($url) || isset($seenUrls[$url])) {
                return;
            }
            $seenUrls[$url] = true;
            $items[] = [
                'url' => $url,
                'title' => $title,
                'meta' => $meta,
                'type' => $type,
            ];
        };

        $addItem(
            $this->imageUrl(),
            'Foto de perfil — ' . $this->full_name,
            'Retrato de estudiante',
            'profile'
        );

        $linkedUser = $this->relationLoaded('user') ? $this->user : $this->user()->with('images')->first();

        if ($linkedUser) {
            $addItem(
                $linkedUser->avatarUrl(),
                'Avatar de cuenta — ' . $linkedUser->name,
                'Avatar personal',
                'avatar'
            );

            $images = $linkedUser->relationLoaded('images') ? $linkedUser->images : $linkedUser->images()->latest()->get();
            foreach ($images as $img) {
                $addItem(
                    $img->url(),
                    $img->title ?: $img->original_name,
                    $img->formattedSize() . ' · ' . ($img->created_at?->format('d/m/Y') ?? ''),
                    'gallery'
                );
            }
        }

        return $items;
    }
}
