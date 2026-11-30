<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory, HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'image',
        'category_id',
        'description',
        'summary',
        'syllabus',
        'detailed_content',
        'learning_outcomes',
        'prerequisites',
        'lab_resources',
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
                $course->slug = static::uniqueSlug($course->name);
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

    public function imageUrl(): string
    {
        if (! empty($this->image)) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }

            if (str_starts_with($this->image, 'img/')) {
                return asset($this->image);
            }

            return asset('storage/'.ltrim($this->image, '/'));
        }

        $categorySlug = $this->category?->slug;

        $fallback = match ($categorySlug) {
            'fundamentos-de-machine-learning' => 'img/courses/machine-learning.jpg',
            'deep-learning-redes-neuronales' => 'img/courses/deep-learning.jpg',
            'nlp-modelos-de-lenguaje-llms' => 'img/courses/nlp-llms.jpg',
            'computer-vision' => 'img/courses/computer-vision.jpg',
            'mlops-ingenieria-de-ia' => 'img/courses/mlops.jpg',
            'ciencia-de-datos-estadistica' => 'img/courses/data-science.jpg',
            default => 'img/courses/machine-learning.jpg',
        };

        return asset($fallback);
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

    public function learningOutcomesList(): array
    {
        if (empty($this->learning_outcomes)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->learning_outcomes))));
    }

    public function labResourcesList(): array
    {
        if (empty($this->lab_resources)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->lab_resources))));
    }

    /**
     * @return array<int, array{title: string, body: string}>
     */
    public function detailedSections(): array
    {
        $content = trim((string) $this->detailed_content);
        if ($content === '') {
            return [];
        }

        $chunks = preg_split('/^##\s+/m', $content, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($chunks) === 1 && ! str_starts_with($content, '## ')) {
            return [[
                'title' => 'Contenido Técnico del Programa',
                'body' => $content,
            ]];
        }

        $sections = [];
        foreach ($chunks as $chunk) {
            $lines = preg_split('/\r\n|\r|\n/', trim($chunk), 2);
            $title = trim($lines[0] ?? 'Lección');
            $body = trim($lines[1] ?? '');
            if ($title !== '') {
                $sections[] = [
                    'title' => $title,
                    'body' => $body,
                ];
            }
        }

        return $sections;
    }
}
