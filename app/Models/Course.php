<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'description',
        'syllabus',
        'level',
        'duration_weeks',
        'hours',
        'instructor',
        'price',
        'tech_stack',
        'video_url',
        'is_featured',
        'students_count',
        'rating',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'price' => 'decimal:2',
            'rating' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Course $course): void {
            if (empty($course->slug)) {
                $course->slug = Str::slug($course->name);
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

    public function students(): HasMany
    {
        return $this->hasMany(Player::class, 'course_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function techStackList(): array
    {
        if (empty($this->tech_stack)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->tech_stack))));
    }

    public function syllabusModules(): array
    {
        if (empty($this->syllabus)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->syllabus))));
    }
}
