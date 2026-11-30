<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Payment;
use App\Models\User;

class CourseAccessService
{
    public function hasGlobalPaidPlan(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->activePlanPaymentsQuery($user)->exists();
    }

    public function hasSingleCoursePayment(?User $user, Course $course): bool
    {
        if (! $user) {
            return false;
        }

        return $this->userSucceededPaymentsQuery($user)
            ->where('plan', 'single')
            ->where('course_id', $course->id)
            ->exists();
    }

    public function canViewContent(?User $user, Course $course): bool
    {
        if (! $user) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $this->hasGlobalPaidPlan($user) || $this->hasSingleCoursePayment($user, $course);
    }

    public function activePlanLabel(?User $user, ?Course $course = null): ?string
    {
        if (! $user) {
            return null;
        }

        if ($user->isAdmin()) {
            return __('Acceso Administrador');
        }

        $globalPayment = $this->activePlanPaymentsQuery($user)
            ->latest('paid_at')
            ->latest()
            ->first();

        if ($globalPayment) {
            return $globalPayment->plan === 'annual'
                ? __('Plan Pro Anual Activo')
                : __('Plan Pro Mensual Activo');
        }

        if ($course && $this->hasSingleCoursePayment($user, $course)) {
            return __('Curso Adquirido');
        }

        return null;
    }

    /**
     * Returns null when the user has global access (admin or monthly/annual plan),
     * or an array of individually purchased course IDs.
     *
     * @return array<int, int>|null
     */
    public function unlockedCourseIds(?User $user): ?array
    {
        if (! $user) {
            return [];
        }

        if ($user->isAdmin() || $this->hasGlobalPaidPlan($user)) {
            return null;
        }

        return $this->userSucceededPaymentsQuery($user)
            ->where('plan', 'single')
            ->whereNotNull('course_id')
            ->pluck('course_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Plans are one-off payments covering one month or one year. A plan bought
     * from a course page also has a course_id, but still expires like any other.
     */
    private function activePlanPaymentsQuery(User $user)
    {
        return $this->userSucceededPaymentsQuery($user)
            ->where(function ($query): void {
                $query->where(fn ($q) => $q->where('plan', 'monthly')->where('paid_at', '>', now()->subMonthNoOverflow()))
                    ->orWhere(fn ($q) => $q->where('plan', 'annual')->where('paid_at', '>', now()->subYearNoOverflow()));
            });
    }

    private function userSucceededPaymentsQuery(User $user)
    {
        return Payment::query()
            ->where('status', 'succeeded')
            // Simulated purchases must not unlock content once Stripe is real
            ->when(
                config('services.stripe.mode') !== 'simulator',
                fn ($query) => $query->where('stripe_mode', config('services.stripe.mode'))
            )
            ->ownedBy($user);
    }
}
