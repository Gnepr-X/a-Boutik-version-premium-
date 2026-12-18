@extends('shop.layouts.app')

@section('title', 'Commande ' . $order->order_number . ' — A-Boutik')

@section('content')
@php
    $stepCurrent = match ($order->status) {
        'pending', 'rejected' => 2,
        default => 3,
    };
@endphp

<div class="wrap page" style="max-width:640px;text-align:center">

    @include('shop.partials.steps', ['current' => $stepCurrent])

    <div class="success-ico">{{ $order->status === 'confirmed' ? '🎉' : '✅' }}</div>
    <h1 class="page-title" style="margin-bottom:6px">
        {{ in_array($order->status, ['pending', 'rejected']) ? 'Commande enregistrée !' : 'Merci pour votre commande !' }}
    </h1>
    <p style="color:var(--ink-soft);margin-bottom:26px">
        N° de commande : <b style="font-family:ui-monospace,Menlo,monospace;color:var(--ink)">{{ $order->order_number }}</b>
    </p>

    @if (in_array($order->status, ['pending', 'rejected']))
        <div class="alert alert-info" style="text-align:left">
            <b>Prochaine étape : le paiement.</b><br>
            Réglez {{ number_format($order->total_amount, 0, ',', ' ') }} FCFA via Wave, puis envoyez votre preuve.
            <div style="margin-top:14px">
                <a href="{{ route('shop.payment', $order) }}" class="btn btn-primary">Payer avec Wave →</a>
            </div>
        </div>
    @elseif ($order->status === 'awaiting_validation')
        <div class="alert alert-info" style="text-align:left">
            ⏳ Votre preuve de paiement a bien été reçue. Notre équipe la vérifie, vous serez prévenu sur WhatsApp.
        </div>
    @elseif ($order->status === 'confirmed')
        <div class="alert alert-ok" style="text-align:left">✓ Paiement confirmé. Votre commande est en cours de préparation.</div>
    @elseif ($order->status === 'shipped')
        <div class="alert alert-ok" style="text-align:left">🚚 Votre commande a été expédiée.</div>
    @elseif ($order->status === 'delivered')
        <div class="alert alert-ok" style="text-align:left">📦 Votre commande a été livrée. Merci de votre confiance !</div>
    @endif

    <div class="card" style="text-align:left;margin-top:8px">
        <div class="kv"><span>Client</span><span>{{ $order->customer_name }}</span></div>
        <div class="kv"><span>Téléphone</span><span>{{ $order->customer_phone }}</span></div>
        <div class="kv"><span>Statut</span><span class="badge badge-warn">{{ $order->statusLabel() }}</span></div>

        @foreach ($order->items as $item)
            <div class="kv">
                <span>{{ $item->product_name }}@if ($item->variant_label) ({{ $item->variant_label }})@endif × {{ $item->quantity }}</span>
                <span>{{ number_format($item->subtotal, 0, ',', ' ') }} FCFA</span>
            </div>
        @endforeach

        <div class="kv" style="font-weight:800;font-size:16px">
            <span style="color:var(--ink)">Total</span>
            <span>{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</span>
        </div>
    </div>

    <a href="{{ route('shop.home') }}" class="btn btn-ghost" style="margin-top:28px">← Retour à la boutique</a>
</div>
@endsection