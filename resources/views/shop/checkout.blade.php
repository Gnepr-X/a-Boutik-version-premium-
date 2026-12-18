@extends('shop.layouts.app')

@section('title', 'Finaliser la commande — A-Boutik')

@section('content')
<div class="wrap page" style="max-width:1000px">

    @include('shop.partials.steps', ['current' => 1])

    <h1 class="page-title" style="text-align:center">Finaliser ma commande</h1>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="two-col">
        <form method="POST" action="{{ route('shop.checkout.store') }}" class="card">
            @csrf
            <h2 style="font-weight:800;font-size:18px;margin-bottom:18px">Vos informations</h2>

            <div class="field">
                <label class="label">Nom complet</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="input" placeholder="ex: Kouassi Aya">
            </div>

            <div class="field">
                <label class="label">Téléphone (WhatsApp de préférence)</label>
                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required class="input" placeholder="ex: 07 00 00 00 00">
                <p class="hint">C'est sur ce numéro que vous recevrez les mises à jour de votre commande.</p>
            </div>

            <div class="field">
                <label class="label">Ville</label>
                <input type="text" name="customer_city" value="{{ old('customer_city') }}" class="input" placeholder="ex: Abidjan, Cocody">
            </div>

            <div class="field">
                <label class="label">Adresse de livraison</label>
                <textarea name="customer_address" rows="3" required class="textarea" placeholder="Quartier, rue, repère...">{{ old('customer_address') }}</textarea>
            </div>

            <div class="field">
                <label class="label">Notes (optionnel)</label>
                <textarea name="customer_notes" rows="2" class="textarea" placeholder="Une précision pour la livraison ?">{{ old('customer_notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="padding:15px">Confirmer la commande →</button>
            <p class="hint" style="text-align:center;margin-top:12px">À l'étape suivante, vous recevrez les instructions pour payer avec Wave.</p>
        </form>

        <div class="card summary">
            <h2 style="font-weight:800;font-size:18px;margin-bottom:14px">Votre commande</h2>

            @foreach ($items as $item)
                <div class="sum-row" style="align-items:flex-start">
                    <span>
                        {{ $item['product']->name }}
                        @if ($item['label'])<br><small style="color:var(--ink-soft)">{{ $item['label'] }}</small>@endif
                        <small style="color:var(--ink-soft)"> × {{ $item['quantity'] }}</small>
                    </span>
                    <span style="white-space:nowrap">{{ number_format($item['subtotal'], 0, ',', ' ') }} FCFA</span>
                </div>
            @endforeach

            <div class="sum-row total"><span>Total</span><span>{{ number_format($total, 0, ',', ' ') }} FCFA</span></div>
        </div>
    </div>
</div>
@endsection