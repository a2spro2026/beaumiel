@extends('layouts.commercial')

@section('title', 'Ma balance')
@section('page-title', 'Ma balance')
@section('eyebrow', 'Finances')

@section('content')
    <section class="overflow-hidden rounded-3xl bg-[#1c2d22] p-6 text-[#fff7e5] shadow-xl md:p-8">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#ddb866]">Balance commerciale calculée</p>
        <div class="mt-6 grid items-center gap-5 md:grid-cols-[1fr_auto_1fr_auto_1fr]">
            <div>
                <p class="text-sm text-[#cfc4a9]">Total commandes</p>
                <p class="mt-2 font-['Fraunces'] text-3xl font-bold">{{ number_format($summary['sales_total'], 2, ',', ' ') }} DH</p>
            </div>
            <span class="hidden text-3xl text-[#ddb866] md:block">−</span>
            <div>
                <p class="text-sm text-[#cfc4a9]">Total encaissé</p>
                <p class="mt-2 font-['Fraunces'] text-3xl font-bold text-emerald-300">{{ number_format($summary['paid_total'], 2, ',', ' ') }} DH</p>
            </div>
            <span class="hidden text-3xl text-[#ddb866] md:block">=</span>
            <div class="rounded-2xl bg-white/10 p-5">
                <p class="text-sm text-[#e8d9b6]">Reste à encaisser</p>
                <p class="mt-2 font-['Fraunces'] text-3xl font-bold text-[#f1c768]">{{ number_format($summary['remaining_total'], 2, ',', ' ') }} DH</p>
            </div>
        </div>
        <p class="mt-6 text-xs text-[#aa9f86]">Calcul basé sur vos commandes non annulées et leurs paiements valides.</p>
    </section>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <x-metric-card label="Nombre de commandes" :value="$summary['orders_count']" />
        <x-metric-card label="Chiffre d’affaires" :value="number_format($summary['sales_total'], 2, ',', ' ').' DH'" tone="honey" />
        <x-metric-card label="Taux encaissé" :value="$summary['sales_total'] > 0 ? number_format(($summary['paid_total'] / $summary['sales_total']) * 100, 1, ',', ' ').' %' : '0 %'" />
    </div>

    <section class="mt-8">
        <div class="mb-4">
            <h2 class="font-['Fraunces'] text-xl font-bold">Historique des encaissements</h2>
            <p class="text-sm text-stone-500">Paiements valides associés à vos commandes. Consultation uniquement.</p>
        </div>

        @if ($payments->isEmpty())
            <x-empty-state title="Aucun encaissement" message="Les paiements valides liés à vos commandes apparaîtront ici." />
        @else
            <div class="overflow-hidden rounded-2xl border border-[#e2dac8] bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-[760px] w-full text-left text-sm">
                        <thead class="bg-[#faf7ef] text-xs uppercase tracking-wide text-stone-500">
                            <tr>
                                <th class="px-5 py-3">Date</th>
                                <th class="px-5 py-3">Commande</th>
                                <th class="px-5 py-3">Client</th>
                                <th class="px-5 py-3">Mode</th>
                                <th class="px-5 py-3">Référence</th>
                                <th class="px-5 py-3 text-right">Montant</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#eee8da]">
                            @foreach ($payments as $payment)
                                <tr>
                                    <td class="px-5 py-4 text-stone-500">{{ $payment->paid_at->format('d/m/Y') }}</td>
                                    <td class="px-5 py-4"><a href="{{ route('commercial.orders.show', $payment->order_id) }}" class="font-semibold text-[#80540e] hover:underline">{{ $payment->order->number }}</a></td>
                                    <td class="px-5 py-4">{{ $payment->order->client->name }}</td>
                                    <td class="px-5 py-4">{{ ucfirst($payment->method) }}</td>
                                    <td class="px-5 py-4 text-stone-500">{{ $payment->reference ?: '—' }}</td>
                                    <td class="px-5 py-4 text-right font-semibold text-emerald-700">{{ number_format((float) $payment->amount, 2, ',', ' ') }} DH</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-5">{{ $payments->links() }}</div>
        @endif
    </section>
@endsection
