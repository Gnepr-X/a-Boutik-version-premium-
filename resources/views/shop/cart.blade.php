@extends('shop.layouts.app')

@section('title', 'Mon panier — A-Boutik')

@section('content')
<div class="wrap page">
    <h1 class="page-title">Mon panier</h1>

    @if (empty($items))
        <div class="empty">
            <div style="font-size:48px;margin-bottom:10px">🛒</div>
            <p style="font-weight:700;color:var(--ink);font-size:18px">Votre panier est vide</p>
            <p style="margin:6px 0 20px">Découvrez nos produits et ajoutez vos coups de cœur.</p>
            <a href="{{ route('shop.home') }}" class="btn btn-primary">Continuer mes achats</a>
        </div>
    @else
        <div class="two-col">

            <div class="card" style="padding-top:6px;padding-bottom:6px">
                @foreach ($items as $item)
                    <div class="line-item">
                        <div class="line-thumb">
                            @if ($item['image'])
                                <img src="{{ asset($item['image']) }}" alt="">
                            @else
                                📦
                            @endif
                        </div>

                        <div class="line-main">
                            <b>{{ $item['product']->name }}</b>
                            @if ($item['label'])<small>{{ $item['label'] }}</small><br>@endif
                            <small>{{ number_format($item['price'], 0, ',', ' ') }} FCFA l'unité</small>
                            @if ($item['stock'] <= 0)
                                <br><span class="badge badge-danger" style="margin-top:6px">Rupture de stock</span>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('shop.cart.update') }}" style="display:flex;align-items:center;gap:8px">
                            @csrf
                            <input type="hidden" name="key" value="{{ $item['key'] }}">
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ max($item['stock'], 1) }}"
                                   class="input" style="width:74px;padding:9px 10px;text-align:center">
                            <button type="submit" class="btn btn-ghost" style="padding:9px 14px;font-size:13px">OK</button>
                        </form>

                        <div class="line-total">{{ number_format($item['subtotal'], 0, ',', ' ') }} FCFA</div>

                        <form method="POST" action="{{ route('shop.cart.remove') }}">
                            @csrf
                            <input type="hidden" name="key" value="{{ $item['key'] }}">
                            <button type="submit" class="link-danger">Retirer</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="card summary">
                <h2 style="font-weight:800;font-size:18px;margin-bottom:14px">Récapitulatif</h2>
                <div class="sum-row"><span>Articles</span><span>{{ collect($items)->sum('quantity') }}</span></div>
                <div class="sum-row"><span>Sous-total</span><span>{{ number_format($total, 0, ',', ' ') }} FCFA</span></div>
                <div class="sum-row total"><span>Total</span><span>{{ number_format($total, 0, ',', ' ') }} FCFA</span></div>

                <a href="{{ route('shop.checkout') }}" class="btn btn-primary btn-block" style="margin-top:18px">Passer la commande →</a>
                <a href="{{ route('shop.home') }}" class="btn btn-ghost btn-block" style="margin-top:10px">Continuer mes achats</a>
            </div>
        </div>
    @endif
</div>
@endsection