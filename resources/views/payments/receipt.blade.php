@extends('layouts.plantilla')

@section('title', __('Recibo') . ' ' . $payment->invoiceNumber())

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4 print:hidden">
        <div>
            <a href="{{ $payment->course ? route('courses.show', $payment->course) : route('plans') }}" class="text-xs font-semibold text-indigo-300 hover:text-indigo-200">
                &larr; {{ __('Volver a :target', ['target' => $payment->course ? $payment->course->name : __('Planes')]) }}
            </a>
            <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold text-white">{{ __('Comprobante de Pago') }}</h1>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="button" onclick="window.print()" class="rounded-xl border border-slate-700 bg-slate-900 px-4 py-2 text-xs font-semibold text-slate-200 hover:border-indigo-400 transition">
                {{ __('Imprimir / Guardar PDF') }}
            </button>
            @auth
                <a href="{{ route('payments.index') }}" class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500 transition">
                    {{ __('Historial de pagos') }}
                </a>
            @endauth
        </div>
    </div>

    {{-- Printable receipt card --}}
    <div class="rounded-3xl border border-slate-800 bg-slate-900/80 p-6 sm:p-8 shadow-2xl print:border-slate-300 print:bg-white print:text-black">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 border-b border-slate-800 pb-6 print:border-slate-300">
            <div>
                <p class="text-xs font-mono uppercase tracking-widest text-cyan-400 print:text-slate-600">{{ $payment->isSimulated() ? __('Tensor Academy · Factura Simulada') : 'Tensor Academy' }}</p>
                <h2 class="mt-1 text-2xl font-extrabold text-white font-mono print:text-black">{{ $payment->invoiceNumber() }}</h2>
                <p class="mt-1 text-xs text-slate-400 print:text-slate-600">
                    {{ __('Fecha:') }} {{ ($payment->paid_at ?? $payment->created_at)->format('d/m/Y H:i') }} UTC
                </p>
            </div>

            <div class="text-left sm:text-right">
                @php
                    $statusClasses = match ($payment->status) {
                        'succeeded' => 'border-emerald-500/40 bg-emerald-500/15 text-emerald-300',
                        'refunded' => 'border-amber-500/40 bg-amber-500/15 text-amber-300',
                        'failed' => 'border-rose-500/40 bg-rose-500/15 text-rose-300',
                        default => 'border-slate-700 bg-slate-800 text-slate-300',
                    };
                @endphp
                <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-mono font-semibold {{ $statusClasses }}">
                    {{ strtoupper($payment->statusLabel()) }}
                </span>
                <p class="mt-2 text-3xl font-extrabold text-white font-mono print:text-black">{{ $payment->formattedAmount() }}</p>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
            <div class="space-y-1">
                <p class="text-xs font-mono uppercase tracking-wider text-slate-400">{{ __('Facturado a') }}</p>
                <p class="font-semibold text-white print:text-black">{{ $payment->customer_name }}</p>
                <p class="text-slate-300 print:text-slate-700">{{ $payment->customer_email }}</p>
            </div>
            <div class="space-y-1">
                <p class="text-xs font-mono uppercase tracking-wider text-slate-400">{{ __('Método de pago') }}</p>
                <p class="font-semibold text-white print:text-black">
                    {{ $payment->card_last4 ? strtoupper($payment->card_brand ?? '').' •••• '.$payment->card_last4 : 'Stripe' }}
                </p>
                @if ($payment->isSimulated())
                    <p class="text-xs text-slate-400">{{ __('Modo:') }} {{ $payment->stripe_mode }} ({{ $payment->stripe_response_snapshot['confirm_transport'] ?? 'stripe-mock' }})</p>
                @endif
            </div>
        </div>

        <div class="mt-8 overflow-x-auto rounded-2xl border border-slate-800 print:border-slate-300">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-950/70 text-xs font-mono uppercase text-slate-400 print:bg-slate-100 print:text-slate-700">
                    <tr>
                        <th class="px-4 py-3">{{ __('Concepto') }}</th>
                        <th class="px-4 py-3">{{ __('Modalidad') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('Importe') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 print:divide-slate-300">
                    <tr>
                        <td class="px-4 py-4 font-semibold text-white print:text-black">{{ $payment->item_name }}</td>
                        <td class="px-4 py-4 text-slate-300 print:text-slate-700">{{ $payment->planLabel() }}</td>
                        <td class="px-4 py-4 text-right font-mono font-bold text-cyan-300 print:text-black">{{ $payment->formattedAmount() }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if ($payment->enrollment)
            <div class="mt-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold text-emerald-200">{{ __('Matrícula vinculada #:id', ['id' => $payment->enrollment->id]) }}</p>
                    <p class="text-xs text-emerald-300/80">{{ __('Estado de matrícula:') }} <span class="font-mono uppercase">{{ $payment->enrollment->status }}</span></p>
                </div>
                @if ($payment->course)
                    <a href="{{ route('courses.show', $payment->course) }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-500 transition print:hidden">
                        {{ __('Acceder al curso') }} &rarr;
                    </a>
                @endif
            </div>
        @endif

        @auth
            @if ($payment->canBeRefundedBy(auth()->user()) && $payment->isRefundable())
                <div class="mt-6 flex justify-end print:hidden">
                    <form action="{{ route('payments.refund', $payment) }}" method="POST" onsubmit="return confirm(@js($payment->isSimulated() ? __('¿Emitir reembolso completo en Stripe Simulator?') : __('¿Emitir reembolso para :invoice?', ['invoice' => $payment->invoiceNumber()])))">
                        @csrf
                        <button type="submit" class="rounded-xl border border-amber-500/40 bg-amber-500/10 px-4 py-2 text-xs font-semibold text-amber-300 hover:bg-amber-500/20 transition">
                            {{ $payment->isSimulated() ? __('Emitir reembolso simulado') : __('Reembolsar') }}
                        </button>
                    </form>
                </div>
            @endif
        @endauth
    </div>

    {{-- Technical Stripe Inspector --}}
    @if ($payment->isSimulated())
    <div x-data="{ open: true }" class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6 print:hidden">
        <button type="button" @click="open = !open" class="w-full flex items-center justify-between text-left">
            <div>
                <h3 class="text-sm font-bold text-white">{{ __('Inspector Técnico de Stripe Simulator') }}</h3>
                <p class="text-xs text-slate-400">{{ __('Trazabilidad de objetos Stripe y eventos Webhook verificados por firma HMAC-SHA256') }}</p>
            </div>
            <span class="text-xs font-mono text-indigo-300" x-text="open ? @js(__('Ocultar')) : @js(__('Mostrar'))"></span>
        </button>

        <div x-show="open" x-transition class="mt-5 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs font-mono">
                <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-3">
                    <span class="block text-slate-500">PaymentIntent ID</span>
                    <span class="text-slate-200 break-all">{{ $payment->stripe_payment_intent_id }}</span>
                </div>
                <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-3">
                    <span class="block text-slate-500">Charge ID</span>
                    <span class="text-slate-200 break-all">{{ $payment->stripe_charge_id ?? '—' }}</span>
                </div>
                <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-3">
                    <span class="block text-slate-500">Checkout Session ID</span>
                    <span class="text-slate-200 break-all">{{ $payment->stripe_checkout_session_id ?? '—' }}</span>
                </div>
                <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-3">
                    <span class="block text-slate-500">{{ __('Refund ID / Transporte') }}</span>
                    <span class="text-slate-200 break-all">{{ $payment->stripe_refund_id ?? __('Sin reembolso') }} &middot; {{ $payment->stripe_response_snapshot['confirm_transport'] ?? $payment->stripe_response_snapshot['transport'] ?? 'stripe-mock' }}</span>
                </div>
            </div>

            <div class="space-y-2">
                <p class="text-xs font-mono uppercase tracking-wider text-slate-400">{{ __('Eventos Webhook Registrados (:count)', ['count' => $payment->webhookEvents->count()]) }}</p>
                @forelse ($payment->webhookEvents as $event)
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-3 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="rounded-md bg-emerald-500/15 px-2 py-0.5 font-mono text-emerald-300">{{ __('Firma OK') }}</span>
                            <span class="font-mono font-semibold text-white">{{ $event->type }}</span>
                        </div>
                        <span class="font-mono text-slate-400">{{ $event->stripe_event_id }} &middot; {{ $event->processed_at?->format('H:i:s') }}</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">{{ __('No hay eventos webhook registrados para esta transacción.') }}</p>
                @endforelse
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
