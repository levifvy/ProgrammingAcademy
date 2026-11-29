@extends('layouts.plantilla')

@section('title', 'Stripe Checkout Simulator')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12"
     x-data="{
        cardNumber: '',
        expMonth: '12',
        expYear: '2029',
        cvc: '424',
        submitting: false,
        get cleanDigits() {
            return this.cardNumber.replace(/\D/g, '');
        },
        get cardBrand() {
            const d = this.cleanDigits;
            if (d.startsWith('4')) return 'VISA';
            if (/^(5[1-5]|2[2-7])/.test(d)) return 'MASTERCARD';
            if (/^3[47]/.test(d)) return 'AMEX';
            return 'CARD';
        },
        formatCard() {
            const d = this.cleanDigits.slice(0, 16);
            this.cardNumber = d.replace(/(\d{4})(?=\d)/g, '$1 ');
        },
        applyTestCard(number, expMonth, expYear, cvc) {
            this.cardNumber = number;
            this.expMonth = expMonth;
            this.expYear = expYear;
            this.cvc = cvc;
        }
     }">

    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-indigo-500/40 bg-indigo-500/10 px-3 py-1 text-xs font-mono text-indigo-300">
                    <span class="h-2 w-2 rounded-full {{ $simulatorStatus['connected'] ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400' }}"></span>
                    Stripe Simulator
                </span>
                @if ($simulatorStatus['connected'])
                    <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-mono text-emerald-300">
                        {{ __('stripe-mock conectado (:version)', ['version' => $simulatorStatus['version']]) }}
                    </span>
                @else
                    <span class="rounded-full border border-amber-500/30 bg-amber-500/10 px-3 py-1 text-xs font-mono text-amber-300">
                        {{ __('Modo simulador local (fallback)') }}
                    </span>
                @endif
            </div>
            <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-white">{{ __('Pasarela de Pago Segura (Simulador Stripe)') }}</h1>
            <p class="mt-1 text-sm text-slate-400">{!! __('Entorno sandbox profesional con SDK oficial :sdk y contenedor :mock. No se realizan cargos reales.', [
                'sdk' => '<code class="text-cyan-300 font-mono">stripe/stripe-php</code>',
                'mock' => '<code class="text-cyan-300 font-mono">stripe-mock</code>',
            ]) !!}</p>
        </div>

        <form action="{{ route('checkout.cancel', $payment) }}" method="POST">
            @csrf
            <button type="submit" class="rounded-xl border border-slate-700 bg-slate-900 px-4 py-2 text-xs font-semibold text-slate-300 hover:border-slate-500 hover:text-white transition">
                &larr; {{ __('Cancelar y volver') }}
            </button>
        </form>
    </div>

    @if (session('payment_error') || $payment->failure_message)
        <div class="mb-6 rounded-2xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200 flex items-start gap-3">
            <svg class="h-5 w-5 text-rose-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            <div>
                <p class="font-semibold text-rose-100">{{ __('Pago rechazado por Stripe Simulator') }} @if($payment->failure_code)<span class="font-mono text-xs text-rose-300">({{ $payment->failure_code }})</span>@endif</p>
                <p class="mt-0.5 text-rose-200">{{ session('payment_error') ?? $payment->failure_message }}</p>
                <p class="mt-1 text-xs text-rose-300/80">{{ __('Puedes corregir o elegir otra tarjeta de prueba para reintentar el cobro.') }}</p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Left column: Order summary + Stripe telemetry --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="rounded-3xl border border-slate-800 bg-slate-900/80 p-6 sm:p-7 shadow-2xl shadow-black/40">
                <p class="text-xs font-mono uppercase tracking-wider text-slate-400">{{ __('Resumen del pedido') }}</p>
                <h2 class="mt-2 text-xl font-bold text-white">{{ $payment->item_name }}</h2>
                <p class="mt-1 text-xs text-indigo-300 font-mono">{{ $payment->planLabel() }}</p>

                @if ($payment->course)
                    <div class="mt-4 rounded-xl border border-slate-800 bg-slate-950/60 p-3.5 text-xs text-slate-300 space-y-1">
                        <p class="font-semibold text-white">{{ $payment->course->name }}</p>
                        <p class="text-slate-400">{{ $payment->course->category?->name }} &middot; {{ __($payment->course->level) }} &middot; {{ $payment->course->hours }}h</p>
                    </div>
                @endif

                <div class="mt-6 space-y-3 border-t border-slate-800 pt-5 text-sm">
                    <div class="flex items-center justify-between text-slate-400">
                        <span>{{ __('Subtotal') }}</span>
                        <span class="font-mono text-slate-200">{{ $payment->formattedAmount() }}</span>
                    </div>
                    <div class="flex items-center justify-between text-slate-400">
                        <span>{{ __('Impuestos / IVA') }}</span>
                        <span class="font-mono text-emerald-400">{{ __('Incluido') }}</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-800 pt-3 text-base font-bold text-white">
                        <span>{{ __('Total a pagar') }}</span>
                        <span class="text-2xl font-mono text-cyan-300">{{ $payment->formattedAmount() }}</span>
                    </div>
                </div>

                <div class="mt-6 rounded-xl border border-slate-800 bg-slate-950/70 p-4 space-y-2 text-xs">
                    <p class="font-mono uppercase tracking-wider text-slate-400">{{ __('Identificadores Stripe Sandbox') }}</p>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Checkout Session</span>
                        <span class="font-mono text-slate-300 truncate max-w-[200px]">{{ $payment->stripe_checkout_session_id }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">PaymentIntent</span>
                        <span class="font-mono text-slate-300 truncate max-w-[200px]">{{ $payment->stripe_payment_intent_id }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Customer</span>
                        <span class="font-mono text-slate-300 truncate max-w-[200px]">{{ $payment->stripe_customer_id }}</span>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-cyan-500/20 bg-cyan-500/5 p-5 text-xs text-slate-300 space-y-2">
                <p class="font-semibold text-cyan-300 flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 1.657-1.343 3-3 3s-3-1.343-3-3 1.343-3 3-3 3 1.343 3 3zm0 0h7m-7 0v8m4-4h3"/>
                    </svg>
                    {{ __('Simulación profesional sin dinero real') }}
                </p>
                <p class="text-slate-400 leading-relaxed">
                    {!! __('Al confirmar el pago se ejecuta el cliente oficial :client apuntando a :base, y se dispara un webhook firmado con HMAC-SHA256 (:header) verificado por :webhook.', [
                        'client' => '<code class="text-slate-200">Stripe\StripeClient</code>',
                        'base' => '<code class="text-slate-200">' . e($simulatorStatus['api_base']) . '</code>',
                        'header' => '<code class="text-slate-200">Stripe-Signature</code>',
                        'webhook' => '<code class="text-slate-200">Stripe\Webhook::constructEvent</code>',
                    ]) !!}
                </p>
            </div>
        </div>

        {{-- Right column: Interactive test cards + Card Payment Form --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-3xl border border-slate-800 bg-slate-900/80 p-6 sm:p-7 shadow-2xl shadow-black/40">
                <div class="mb-6">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-xs font-mono uppercase tracking-wider text-slate-400">{{ __('Tarjetas oficiales de prueba (1 clic para rellenar)') }}</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                        @foreach ($testCards as $card)
                            @php
                                [$brandClass, $badgeClass] = match ($card['tone']) {
                                    'emerald' => ['text-emerald-300', 'text-emerald-400'],
                                    'cyan' => ['text-cyan-300', 'text-cyan-400'],
                                    'amber' => ['text-amber-300', 'text-amber-400'],
                                    default => ['text-rose-300', 'text-rose-400'],
                                };
                            @endphp
                            <button type="button"
                                    @click="applyTestCard('{{ $card['number'] }}', '{{ $card['exp_month'] }}', '{{ $card['exp_year'] }}', '{{ $card['cvc'] }}')"
                                    class="text-left rounded-xl border border-slate-800 bg-slate-950/80 p-2.5 hover:border-indigo-500/60 hover:bg-slate-900 transition">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="text-xs font-semibold text-white">{{ $card['label'] }}</span>
                                    <span class="text-[10px] font-mono {{ $brandClass }}">{{ $card['brand'] }}</span>
                                </div>
                                <p class="mt-1 font-mono text-[11px] text-slate-400">{{ $card['number'] }}</p>
                                <p class="mt-0.5 text-[10px] {{ $badgeClass }}">{{ $card['badge'] }}</p>
                            </button>
                        @endforeach
                    </div>
                </div>

                <form action="{{ route('checkout.confirm', $payment) }}" method="POST" @submit="submitting = true" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="customer_name" class="block text-xs font-medium text-slate-300 mb-1.5">{{ __('Nombre del titular / estudiante') }}</label>
                            <input id="customer_name" type="text" name="customer_name" required
                                   value="{{ old('customer_name', $payment->customer_name === 'Invitado Tensor' ? '' : $payment->customer_name) }}"
                                   placeholder="{{ __('Ej. Ada Lovelace') }}"
                                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                        </div>
                        <div>
                            <label for="customer_email" class="block text-xs font-medium text-slate-300 mb-1.5">{{ __('Correo electrónico para el recibo') }}</label>
                            <input id="customer_email" type="email" name="customer_email" required
                                   value="{{ old('customer_email', $payment->customer_email) }}"
                                   placeholder="{{ __('tu@email.com') }}"
                                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-300">{{ __('Datos de la tarjeta') }}</span>
                            <span class="rounded-md border border-slate-700 bg-slate-900 px-2.5 py-0.5 text-[11px] font-mono text-cyan-300" x-text="cardBrand"></span>
                        </div>

                        <div>
                            <label for="card_number" class="block text-xs text-slate-400 mb-1">{{ __('Número de tarjeta') }}</label>
                            <input id="card_number" type="text" name="card_number" required inputmode="numeric" maxlength="19"
                                   x-model="cardNumber" @input="formatCard()"
                                   placeholder="4242 4242 4242 4242"
                                   class="w-full rounded-xl border border-slate-700 bg-slate-900 px-4 py-3 font-mono text-sm text-white tracking-wider focus:border-indigo-500 focus:outline-none">
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label for="exp_month" class="block text-xs text-slate-400 mb-1">{{ __('Mes (MM)') }}</label>
                                <input id="exp_month" type="text" name="exp_month" required maxlength="2"
                                       x-model="expMonth" placeholder="12"
                                       class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3.5 py-2.5 font-mono text-sm text-white focus:border-indigo-500 focus:outline-none">
                            </div>
                            <div>
                                <label for="exp_year" class="block text-xs text-slate-400 mb-1">{{ __('Año (YYYY)') }}</label>
                                <input id="exp_year" type="text" name="exp_year" required maxlength="4"
                                       x-model="expYear" placeholder="2029"
                                       class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3.5 py-2.5 font-mono text-sm text-white focus:border-indigo-500 focus:outline-none">
                            </div>
                            <div>
                                <label for="cvc" class="block text-xs text-slate-400 mb-1">CVC</label>
                                <input id="cvc" type="text" name="cvc" required maxlength="4"
                                       x-model="cvc" placeholder="424"
                                       class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3.5 py-2.5 font-mono text-sm text-white focus:border-indigo-500 focus:outline-none">
                            </div>
                        </div>
                    </div>

                    <button type="submit" :disabled="submitting"
                            class="w-full rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-3.5 text-sm font-bold text-white hover:from-indigo-500 hover:to-violet-500 transition shadow-lg shadow-indigo-600/30 disabled:opacity-60">
                        <span x-show="!submitting">{{ __('Pagar :amount con Stripe Simulator', ['amount' => $payment->formattedAmount()]) }}</span>
                        <span x-show="submitting" style="display: none;">{{ __('Procesando en Stripe Simulator...') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- 3D Secure 2.0 Challenge Modal --}}
    @if ($payment->status === 'requires_action')
        <div class="keep-dark fixed inset-0 z-50 flex items-center justify-center bg-slate-950/85 backdrop-blur-sm p-4">
            <div class="w-full max-w-md rounded-3xl border border-cyan-500/40 bg-slate-900 p-7 shadow-2xl shadow-cyan-950/50">
                <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-cyan-500/15 text-cyan-300 font-mono text-xs font-bold">3DS</span>
                        <div>
                            <h3 class="text-base font-bold text-white">{{ __('Verificación 3D Secure 2.0') }}</h3>
                            <p class="text-xs text-slate-400">{{ __('Autenticación bancaria simulada') }}</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-cyan-500/15 px-2.5 py-0.5 text-[11px] font-mono text-cyan-300">Visa Identity Check</span>
                </div>

                <div class="mt-5 space-y-3 text-sm text-slate-300">
                    <p>{!! __('Tu banco emisor solicita confirmar la compra en :brand por un importe de :amount.', [
                        'brand' => '<strong class="text-white">Tensor Academy</strong>',
                        'amount' => '<strong class="font-mono text-cyan-300">' . e($payment->formattedAmount()) . '</strong>',
                    ]) !!}</p>
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-3 text-xs font-mono text-slate-400 space-y-1">
                        <div>{{ __('Tarjeta:') }} {{ strtoupper($payment->card_brand ?? 'VISA') }} •••• {{ $payment->card_last4 ?? '3220' }}</div>
                        <div>PaymentIntent: {{ $payment->stripe_payment_intent_id }}</div>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <form action="{{ route('checkout.3ds', $payment) }}" method="POST">
                        @csrf
                        <input type="hidden" name="decision" value="fail">
                        <button type="submit" class="w-full rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-2.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/20 transition">
                            {{ __('Rechazar desafío') }}
                        </button>
                    </form>
                    <form action="{{ route('checkout.3ds', $payment) }}" method="POST">
                        @csrf
                        <input type="hidden" name="decision" value="approve">
                        <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-emerald-500 transition shadow-lg shadow-emerald-600/25">
                            {{ __('Aprobar autenticación') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
