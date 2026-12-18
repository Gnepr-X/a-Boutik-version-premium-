@extends('shop.layouts.app')

@section('title', $category->name . ' — A-Boutik')

@section('content')
<div class="wrap page">

    <div class="crumbs">
        <a href="{{ route('shop.home') }}">Accueil</a> / <span style="color:var(--ink)">{{ $category->name }}</span>
    </div>

    <div class="section-head">
        <div>
            <h1 class="page-title" style="margin-bottom:6px">{{ $category->name }}</h1>
            <p class="section-sub">
                {{ $products->total() }} produit(s)
                @if ($category->description) · {{ $category->description }} @endif
            </p>
        </div>

        <form method="GET">
            <select name="sort" onchange="this.form.submit()" class="input" style="width:auto;padding:10px 14px">
                <option value="">Trier par : nouveautés</option>
                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
            </select>
        </form>
    </div>

    @if ($products->isEmpty())
        <div class="empty">Aucun produit disponible dans cette catégorie pour le moment.</div>
    @else
        <div class="products">
            @foreach ($products as $product)
                @include('shop.partials.product-card', ['product' => $product])
            @endforeach
        </div>

        <div style="margin-top:32px">{{ $products->links() }}</div>
    @endif
</div>
@endsection