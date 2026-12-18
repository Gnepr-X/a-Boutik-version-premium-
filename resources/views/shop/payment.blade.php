@extends('shop.layouts.app')

@section('title', 'Paiement — Commande ' . $order->order_number)

@section('content')
<div class="wrap page" style="max-width:720px">

    @include('shop.partials.steps', ['current' => 2])

    <h1 class="page-title" style="text-align:center;margin-bottom:6px">Paiement de votre commande</h1>
    <p style="text-align:center;color:var(--ink-soft);font-size:14px;margin-bottom:28px">Commande n° {{ $order->order_number }}</p>

    @if ($order->status === 'rejected' && $order->payment && $order->payment->rejection_reason)
        <div class="alert alert-danger">
            <b>Votre précédente preuve de paiement a été rejetée.</b><br>
            Motif : {{ $order->payment->rejection_reason }}<br>
            Merci de renvoyer une nouvelle preuve ci-dessous.
        </div>
    @endif

    {{-- Carte de paiement --}}
    <div class="pay-box" style="margin-bottom:24px">
        <p style="font-size:13px;color:#aab0c0">Montant à payer</p>
        <p class="pay-amount">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</p>

        <div style="margin-top:14px">
            <div class="pay-row"><span>Numéro Wave</span><b>{{ config('services.wave.merchant_number') }}</b></div>
            <div class="pay-row"><span>Bénéficiaire</span><b style="font-family:inherit">{{ config('services.wave.merchant_name') }}</b></div>
        </div>
    </div>

    {{-- Comment faire --}}
    <div class="card" style="margin-bottom:24px">
        <h2 style="font-weight:800;font-size:17px;margin-bottom:16px">Comment payer ?</h2>
        <ol class="howto">
            <li>Ouvrez votre application <b>Wave</b>.</li>
            <li>Envoyez exactement <b>{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</b> au numéro ci-dessus.</li>
            <li>Faites une capture d'écran de la confirmation de paiement.</li>
            <li>Envoyez cette capture avec le formulaire ci-dessous.</li>
        </ol>
    </div>

    {{-- Upload preuve --}}
    <form method="POST" action="{{ route('shop.payment.store', $order) }}" enctype="multipart/form-data" class="card">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <h2 style="font-weight:800;font-size:17px;margin-bottom:16px">Envoyer ma preuve de paiement</h2>

        <div class="field">
            <label class="label">Capture d'écran du paiement</label>
            <input type="file" name="proof_image" accept="image/*" required class="input" style="padding:10px">
        </div>

        <div class="field">
            <label class="label">Référence de transaction Wave (optionnel)</label>
            <input type="text" name="wave_reference" value="{{ old('wave_reference') }}" class="input" placeholder="Visible sur votre reçu Wave">
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="padding:15px">Envoyer ma preuve de paiement</button>
    </form>
</div>
@endsection