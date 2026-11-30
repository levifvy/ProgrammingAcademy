<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'user_id',
        'course_id',
        'enrollment_id',
        'customer_name',
        'customer_email',
        'plan',
        'item_name',
        'amount_cents',
        'currency',
        'status',
        'stripe_mode',
        'stripe_customer_id',
        'stripe_checkout_session_id',
        'stripe_payment_intent_id',
        'stripe_charge_id',
        'stripe_refund_id',
        'card_brand',
        'card_last4',
        'failure_code',
        'failure_message',
        'stripe_response_snapshot',
        'paid_at',
        'refunded_at',
    ];

    protected static function booted(): void
    {
        static::creating(function (Payment $payment) {
            if (empty($payment->uuid)) {
                $payment->uuid = Str::uuid()->toString();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'amount_cents' => 'integer',
            'stripe_response_snapshot' => 'array',
            'paid_at' => 'datetime',
            'refunded_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function scopeOwnedBy(Builder $query, User $user): void
    {
        $query->where(function (Builder $q) use ($user): void {
            $q->where('user_id', $user->id);

            if ($user->hasConfirmedEmail()) {
                $q->orWhereRaw('LOWER(customer_email) = ?', [mb_strtolower($user->email)]);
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

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function webhookEvents(): HasMany
    {
        return $this->hasMany(StripeWebhookEvent::class)->latest();
    }

    public function formattedAmount(): string
    {
        $symbol = match (strtolower($this->currency)) {
            'usd' => '$',
            'gbp' => '£',
            default => '€',
        };

        return $symbol.number_format($this->amount_cents / 100, 2, ',', '.');
    }

    public function invoiceNumber(): string
    {
        $year = ($this->created_at ?? now())->format('Y');

        return sprintf('TA-%s-%06d', $year, $this->id ?? 0);
    }

    public function planLabel(): string
    {
        return match ($this->plan) {
            'monthly' => __('Plan Pro Mensual'),
            'annual' => __('Plan Pro Anual'),
            default => __('Curso Individual'),
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'succeeded' => __('Pagado'),
            'requires_action' => __('Verificación 3DS'),
            'failed' => __('Rechazado'),
            'canceled' => __('Cancelado'),
            'refunded' => __('Reembolsado'),
            default => __('Pendiente'),
        };
    }

    public function isPaid(): bool
    {
        return $this->status === 'succeeded';
    }

    public function isSimulated(): bool
    {
        return $this->stripe_mode === 'simulator';
    }

    public function canBeRefundedBy(User $user): bool
    {
        return $user->isAdmin()
            || $this->user_id === $user->id
            || ($user->hasConfirmedEmail() && strcasecmp($this->customer_email, $user->email) === 0);
    }

    public function isRefundable(): bool
    {
        return $this->status === 'succeeded' && empty($this->stripe_refund_id);
    }
}
