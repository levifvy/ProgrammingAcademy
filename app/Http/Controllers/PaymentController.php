<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Payment;
use App\Models\StripeWebhookEvent;
use App\Services\StripeGatewayService;
use App\Services\StripeWebhookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Stripe\Exception\ApiErrorException;

class PaymentController extends Controller
{
    public function __construct(
        private readonly StripeGatewayService $gateway,
        private readonly StripeWebhookService $webhooks
    ) {}

    public function startCourseCheckout(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:120'],
            'student_email' => ['required', 'email', 'max:255'],
            'plan' => ['required', 'in:single,monthly,annual'],
        ]);

        $pricing = StripeGatewayService::resolvePricing($validated['plan'], $course);

        $payment = Payment::create([
            'uuid' => Str::uuid()->toString(),
            'user_id' => $request->user()?->id,
            'course_id' => $course->id,
            'customer_name' => $validated['student_name'],
            'customer_email' => $validated['student_email'],
            'plan' => $validated['plan'],
            'item_name' => $pricing['item_name'],
            'amount_cents' => $pricing['amount_cents'],
            'currency' => strtolower((string) config('services.stripe.currency', 'eur')),
            'status' => 'pending',
            'stripe_mode' => $this->gateway->mode(),
        ]);

        return $this->beginCheckout($payment);
    }

    public function startPlanCheckout(Request $request, string $plan): RedirectResponse
    {
        abort_unless(in_array($plan, ['monthly', 'annual'], true), 404);

        $pricing = StripeGatewayService::resolvePricing($plan);
        $user = $request->user();

        $payment = Payment::create([
            'uuid' => Str::uuid()->toString(),
            'user_id' => $user?->id,
            'course_id' => null,
            'customer_name' => $user?->name ?: 'Invitado Tensor',
            'customer_email' => $user?->email ?: '',
            'plan' => $plan,
            'item_name' => $pricing['item_name'],
            'amount_cents' => $pricing['amount_cents'],
            'currency' => strtolower((string) config('services.stripe.currency', 'eur')),
            'status' => 'pending',
            'stripe_mode' => $this->gateway->mode(),
        ]);

        return $this->beginCheckout($payment);
    }

    private function beginCheckout(Payment $payment): RedirectResponse
    {
        try {
            $init = $this->gateway->initializeCheckout($payment);
        } catch (ApiErrorException|\RuntimeException $e) {
            report($e);
            $payment->update(['status' => 'failed', 'failure_code' => 'checkout_unavailable']);

            return $this->redirectToOrigin($payment)->withErrors(['payment' => $this->stripeUnavailableMessage()]);
        }

        $payment->update([
            'stripe_customer_id' => $init['stripe_customer_id'],
            'stripe_checkout_session_id' => $init['stripe_checkout_session_id'],
            'stripe_payment_intent_id' => $init['stripe_payment_intent_id'],
            'stripe_response_snapshot' => $init['snapshot'],
        ]);

        return redirect()->route('checkout.show', $payment);
    }

    private function redirectToOrigin(Payment $payment): RedirectResponse
    {
        return $payment->course
            ? redirect()->route('courses.show', $payment->course)
            : redirect()->route('plans');
    }

    private function stripeUnavailableMessage(): string
    {
        return __('No se pudo completar la operación con Stripe. Inténtalo de nuevo más tarde.');
    }

    /**
     * Returns where to send the customer when this payment can't (or needn't) be paid here.
     */
    private function redirectIfNotPayable(Payment $payment): ?RedirectResponse
    {
        if (in_array($payment->status, ['succeeded', 'refunded'], true)) {
            return redirect()->route('payments.receipt', $payment);
        }

        if ($payment->status === 'canceled' || $payment->stripe_mode !== $this->gateway->mode()) {
            return $this->redirectUnavailable($payment);
        }

        return $this->gateway->isSimulator() ? null : $this->redirectToHostedCheckout($payment);
    }

    private function redirectToHostedCheckout(Payment $payment): RedirectResponse
    {
        if (blank($payment->stripe_checkout_session_id)) {
            return $this->redirectUnavailable($payment);
        }

        try {
            $session = $this->gateway->retrieveCheckoutSession($payment);
        } catch (ApiErrorException $e) {
            report($e);

            return $this->redirectToOrigin($payment)->withErrors(['payment' => $this->stripeUnavailableMessage()]);
        }

        return match (true) {
            $session->status === 'complete' => redirect()->route('payments.receipt', $payment),
            $session->status === 'open' && filled($session->url) => redirect()->away($session->url),
            default => $this->redirectUnavailable($payment),
        };
    }

    private function redirectUnavailable(Payment $payment): RedirectResponse
    {
        return $this->redirectToOrigin($payment)
            ->withErrors(['payment' => __('Este pago ya no está disponible. Inicia uno nuevo para continuar.')]);
    }

    public function show(Payment $payment): View|RedirectResponse
    {
        if ($redirect = $this->redirectIfNotPayable($payment)) {
            return $redirect;
        }

        $payment->load('course.category');

        return view('payments.checkout', [
            'payment' => $payment,
            'simulatorStatus' => $this->gateway->simulatorStatus(),
            'testCards' => StripeGatewayService::testCards(),
        ]);
    }

    public function confirm(Request $request, Payment $payment): RedirectResponse
    {
        if ($redirect = $this->redirectIfNotPayable($payment)) {
            return $redirect;
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:255'],
            'card_number' => ['required', 'string', 'max:32'],
            'exp_month' => ['required', 'string', 'max:4'],
            'exp_year' => ['required', 'string', 'max:4'],
            'cvc' => ['required', 'string', 'max:4'],
        ]);

        $payment->update([
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'user_id' => $payment->user_id ?? $request->user()?->id,
        ]);

        $result = $this->gateway->confirmCardPayment(
            $payment,
            $validated['card_number'],
            $validated['exp_month'],
            $validated['exp_year'],
            $validated['cvc']
        );

        if ($result['status'] === 'requires_action') {
            $payment->update([
                'status' => 'requires_action',
                'card_brand' => $result['brand'],
                'card_last4' => $result['last4'],
                'failure_code' => null,
                'failure_message' => null,
            ]);

            return redirect()->route('checkout.show', $payment);
        }

        if ($result['status'] === 'failed') {
            $this->webhooks->dispatchSimulatedEvent('payment_intent.payment_failed', $payment, [
                'card_brand' => $result['brand'],
                'card_last4' => $result['last4'],
                'last_payment_error' => [
                    'code' => $result['failure_code'],
                    'message' => $result['failure_message'],
                ],
            ]);

            return redirect()
                ->route('checkout.show', $payment)
                ->withInput($request->except(['card_number', 'cvc']))
                ->with('payment_error', $result['failure_message']);
        }

        $this->webhooks->dispatchSimulatedEvent('payment_intent.succeeded', $payment, [
            'latest_charge' => $result['charge_id'],
            'card_brand' => $result['brand'],
            'card_last4' => $result['last4'],
            'snapshot' => $result['snapshot'],
        ]);

        return redirect()
            ->route('payments.receipt', $payment)
            ->with('success', __('¡Pago procesado con éxito mediante Stripe Simulator!'));
    }

    public function completeThreeDs(Request $request, Payment $payment): RedirectResponse
    {
        if ($redirect = $this->redirectIfNotPayable($payment)) {
            return $redirect;
        }

        if ($payment->status !== 'requires_action') {
            return redirect()->route('checkout.show', $payment);
        }

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,fail'],
        ]);

        if ($validated['decision'] === 'fail') {
            $message = __('La autenticación 3D Secure fue cancelada o rechazada.');
            $this->webhooks->dispatchSimulatedEvent('payment_intent.payment_failed', $payment, [
                'card_brand' => $payment->card_brand ?: 'visa',
                'card_last4' => $payment->card_last4 ?: '3220',
                'last_payment_error' => [
                    'code' => '3ds_authentication_failed',
                    'message' => $message,
                ],
            ]);

            return redirect()
                ->route('checkout.show', $payment)
                ->with('payment_error', $message);
        }

        $result = $this->gateway->confirmCardPayment(
            $payment,
            '4000000000003220',
            '11',
            '2029',
            '322',
            true
        );

        $this->webhooks->dispatchSimulatedEvent('payment_intent.succeeded', $payment, [
            'latest_charge' => $result['charge_id'],
            'card_brand' => $result['brand'],
            'card_last4' => $result['last4'],
            'snapshot' => $result['snapshot'],
        ]);

        return redirect()
            ->route('payments.receipt', $payment)
            ->with('success', __('¡Verificación 3D Secure 2.0 completada y pago confirmado!'));
    }

    public function cancel(Payment $payment): RedirectResponse
    {
        if (! in_array($payment->status, ['succeeded', 'refunded'], true)) {
            $payment->update(['status' => 'canceled']);
        }

        if ($payment->course) {
            return redirect()
                ->route('courses.show', $payment->course)
                ->with('success', __('Has cancelado el proceso de pago en Stripe Simulator.'));
        }

        return redirect()
            ->route('plans')
            ->with('success', __('Has cancelado el proceso de suscripción en Stripe Simulator.'));
    }

    public function receipt(Payment $payment): View
    {
        $payment->load(['course.category', 'enrollment', 'webhookEvents']);

        return view('payments.receipt', [
            'payment' => $payment,
            'simulatorStatus' => $this->gateway->simulatorStatus(),
        ]);
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Payment::with(['course.category', 'enrollment'])->latest();
        if (! $user->isAdmin()) {
            $query->ownedBy($user);
        }

        // Before paginate(), which limits the query to the current page
        $allMatching = (clone $query)->toBase()->get(['status', 'amount_cents']);
        $payments = $query->paginate(15);

        $kpis = [
            'total_count' => $allMatching->count(),
            'paid_count' => $allMatching->where('status', 'succeeded')->count(),
            'paid_cents' => $allMatching->where('status', 'succeeded')->sum('amount_cents'),
            'refunded_count' => $allMatching->where('status', 'refunded')->count(),
        ];

        $webhookEvents = $user->isAdmin()
            ? StripeWebhookEvent::with('payment')->latest()->take(12)->get()
            : collect();

        return view('payments.index', [
            'payments' => $payments,
            'kpis' => $kpis,
            'webhookEvents' => $webhookEvents,
            'simulatorStatus' => $this->gateway->simulatorStatus(),
        ]);
    }

    public function refund(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless($payment->canBeRefundedBy($request->user()), 403);

        if (! $payment->isRefundable()) {
            return back()->withErrors(['payment' => __('Este pago no está disponible para reembolso.')]);
        }

        try {
            $refund = $this->gateway->refundPayment($payment);
        } catch (ApiErrorException|\RuntimeException $e) {
            report($e);

            return back()->withErrors(['payment' => $this->stripeUnavailableMessage()]);
        }

        $this->webhooks->dispatchSimulatedEvent('charge.refunded', $payment, [
            'refund_id' => $refund['refund_id'],
            'snapshot' => $refund['snapshot'],
        ]);

        return back()->with('success', __('Reembolso emitido correctamente (:id).', ['id' => $refund['refund_id']]));
    }
}
