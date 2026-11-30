<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'student_name',
        'student_email',
        'plan',
        'status',
    ];

    public function scopeOwnedBy(Builder $query, User $user): void
    {
        $query->where(function (Builder $q) use ($user): void {
            $q->where('user_id', $user->id);

            if ($user->hasConfirmedEmail()) {
                $q->orWhereRaw('LOWER(student_email) = ?', [mb_strtolower($user->email)]);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
