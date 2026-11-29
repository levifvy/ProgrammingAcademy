@extends('layouts.plantilla')

@section('title', __('Pagos y Facturas'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 flex-wrap">
                <span class="text-xs font-mono uppercase tracking-widest text-cyan-400">{{ __('Facturación Stripe Simulator') }}</span>
                <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-mono {{ $simulatorStatus['connected'] ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300' : 'border-amber-500/30 bg-amber-500/10 text-amber-300' }}">
                    {{ $simulatorStatus['connected'] ? __('stripe-mock activo') : __('fallback local') }}
                </span>
            </div>
            <h1 class="mt-2 text-3xl font-extrabold text-white">{{ __('Pagos, Facturas y Reembolsos') }}</h1>
            <p class="mt-1 text-sm text-slate-400">{{ __('Consulta todas tus transacciones procesadas en el simulador de Stripe.') }}</p>
        </div>

        <a href="{{ route('plans') }}" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition text-center shrink-0">
            {{ __('+ Nueva suscripción') }}
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-5">
            <span class="text-xs font-mono uppercase text-slate-400">{{ __('Transacciones') }}</span>
            <p class="mt-2 text-3xl font-extrabold text-white font-mono">{{ $kpis['total_count'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-5">
            <span class="text-xs font-mono uppercase text-slate-400">{{ __('Pagos completados') }}</span>
            <p class="mt-2 text-3xl font-extrabold text-emerald-300 font-mono">{{ $kpis['paid_count'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-5">
            <span class="text-xs font-mono uppercase text-slate-400">{{ __('Volumen aprobado') }}</span>
            <p class="mt-2 text-3xl font-extrabold text-cyan-300 font-mono">€{{ number_format($kpis['paid_cents'] / 100, 2, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-5">
            <span class="text-xs font-mono uppercase text-slate-400">{{ __('Reembolsos') }}</span>
            <p class="mt-2 text-3xl font-extrabold text-amber-300 font-mono">{{ $kpis['refunded_count'] }}</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/70">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-950/80 text-xs font-mono uppercase text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-4">{{ __('Factura') }}</th>
                        <th class="px-5 py-4">{{ __('Concepto') }}</th>
                        <th class="px-5 py-4">{{ __('Cliente') }}</th>
                        <th class="px-5 py-4">{{ __('Tarjeta') }}</th>
                        <th class="px-5 py-4">{{ __('Estado') }}</th>
                        <th class="px-5 py-4 text-right">{{ __('Importe') }}</th>
                        <th class="px-5 py-4 text-right">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="px-5 py-4 font-mono text-xs text-slate-300">
                                <div>{{ $payment->invoiceNumber() }}</div>
                                <div class="text-[11px] text-slate-500">{{ $payment->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-white">{{ $payment->item_name }}</p>
                                <p class="text-xs text-indigo-300">{{ $payment->planLabel() }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-300">
                                <div>{{ $payment->customer_name }}</div>
                                <div class="text-slate-500">{{ $payment->customer_email }}</div>
                            </td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-300">
                                @if ($payment->card_last4)
                                    {{ strtoupper($payment->card_brand ?? 'CARD') }} •••• {{ $payment->card_last4 }}
                                @else
                                    <span class="text-slate-500">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $badge = match ($payment->status) {
                                        'succeeded' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
                                        'refunded' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
                                        'failed' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
                                        'requires_action' => 'bg-cyan-500/15 text-cyan-300 border-cyan-500/30',
                                        default => 'bg-slate-800 text-slate-300 border-slate-700',
                                    };
                                @endphp
                                <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-mono {{ $badge }}">
                                    {{ $payment->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right font-mono font-bold text-white">{{ $payment->formattedAmount() }}</td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @if (in_array($payment->status, ['pending', 'requires_action', 'failed'], true))
                                        <a href="{{ route('checkout.show', $payment) }}" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500">
                                            {{ __('Completar') }}
                                        </a>
                                    @else
                                        <a href="{{ route('payments.receipt', $payment) }}" class="rounded-lg border border-slate-700 bg-slate-950 px-3 py-1.5 text-xs font-semibold text-slate-200 hover:border-indigo-400">
                                            {{ __('Recibo') }}
                                        </a>
                                    @endif

                                    @if ($payment->isRefundable())
                                        <form action="{{ route('payments.refund', $payment) }}" method="POST" onsubmit="return confirm(@js(__('¿Emitir reembolso para :invoice?', ['invoice' => $payment->invoiceNumber()])))">
                                            @csrf
                                            <button type="submit" class="rounded-lg border border-amber-500/40 bg-amber-500/10 px-3 py-1.5 text-xs font-semibold text-amber-300 hover:bg-amber-500/20">
                                                {{ __('Reembolsar') }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                                {{ __('Todavía no tienes transacciones registradas en la pasarela de pagos.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($payments->hasPages())
            <div class="border-t border-slate-800 px-5 py-4">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

    @if ($webhookEvents->isNotEmpty())
        <div class="rounded-3xl border border-slate-800 bg-slate-900/70 p-6 space-y-4">
            <div>
                <h2 class="text-lg font-bold text-white">{{ __('Últimos Eventos Webhook Verificados (Admin)') }}</h2>
                <p class="text-xs text-slate-400">{!! __('Eventos procesados mediante :code con idempotencia garantizada.', ['code' => '<code class="text-cyan-300">Stripe\Webhook::constructEvent</code>']) !!}</p>
            </div>
            <div class="space-y-2">
                @foreach ($webhookEvents as $event)
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 px-4 py-3 flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-3">
                            <span class="rounded-md bg-emerald-500/15 px-2 py-0.5 font-mono text-emerald-300">HMAC OK</span>
                            <span class="font-mono font-semibold text-white">{{ $event->type }}</span>
                            @if ($event->payment)
                                <a href="{{ route('payments.receipt', $event->payment) }}" class="text-indigo-300 hover:underline font-mono">
                                    {{ $event->payment->invoiceNumber() }}
                                </a>
                            @endif
                        </div>
                        <span class="font-mono text-slate-400">{{ $event->stripe_event_id }} &middot; {{ $event->processed_at?->format('d/m H:i:s') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
