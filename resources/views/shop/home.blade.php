@extends('shop.layouts.app')

@section('title', 'A-Boutik — Boutique en ligne')

@section('content')

    {{-- HERO --}}
    <section class="hero">
        <div class="wrap">
            <div class="hero-grid">
                <div>
                    <span class="hero-tag">✨ Nouvelle collection disponible</span>
                    <h1>Tout ce qu'il vous faut, <span>livré chez vous.</span></h1>
                    <p class="lead">Parcourez nos catégories, choisissez vos produits et payez simplement avec Wave. On vous tient informé à chaque étape sur WhatsApp.</p>
                    <div class="hero-cta">
                        <a href="#categories" class="btn btn-primary">Explorer la boutique →</a>
                        <a href="#nouveautes" class="btn btn-ghost">Voir les nouveautés</a>
                    </div>
                </div>

                @php $heroProducts = $latestProducts->take(3); @endphp
                <div class="hero-visual">
                    @foreach ([0, 1, 2] as $i)
                        @php
                            $hp = $heroProducts->get($i);
                            $himg = $hp ? ($hp->images->firstWhere('is_primary', true) ?? $hp->images->first()) : null;
                        @endphp
                        <div class="hero-tile">
                            @if ($himg)
                                <img src="{{ asset($himg->image_path) }}" alt="{{ $hp->name }}">
                            @else
                                {{ ['🛍️', '👟', '🎧'][$i] }}
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="trust">
                <div class="trust-item"><div class="trust-ico">🚚</div><div><b>Livraison rapide</b><span>Directement à votre adresse</span></div></div>
                <div class="trust-item"><div class="trust-ico">💳</div><div><b>Paiement Wave</b><span>Simple, rapide, sans carte bancaire</span></div></div>
                <div class="trust-item"><div class="trust-ico">💬</div><div><b>Suivi WhatsApp</b><span>Chaque étape de votre commande</span></div></div>
            </div>
        </div>
    </section>

    {{-- CATÉGORIES --}}
    <section id="categories" class="section">
        <div class="wrap">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Nos catégories</h2>
                    <p class="section-sub">Trouvez rapidement ce que vous cherchez</p>
                </div>
            </div>

            @if ($categories->isEmpty())
                <div class="empty">Aucune catégorie disponible pour le moment. Revenez bientôt !</div>
            @else
                @php $emojis = ['🛍️', '👗', '📱', '🏠', '👟', '💄', '🎮', '📚']; @endphp
                <div class="cat-grid">
                    @foreach ($categories as $i => $category)
                        <a href="{{ route('shop.category', $category) }}" class="cat-card">
                            @if ($category->image)
                                <img src="{{ asset($category->image) }}" alt="{{ $category->name }}">
                            @else
                                <span class="cat-emoji">{{ $emojis[$i % count($emojis)] }}</span>
                            @endif
                            <div class="cat-info">
                                <b>{{ $category->name }}</b>
                                <span>{{ $category->active_products_count }} produit(s)</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- COUPS DE CŒUR --}}
    @if ($featuredProducts->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <h2 class="section-title">Sélection du moment</h2>
                        <p class="section-sub">Nos coups de cœur à ne pas manquer</p>
                    </div>
                </div>
                <div class="products">
                    @foreach ($featuredProducts as $product)
                        @include('shop.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- NOUVEAUTÉS --}}
    <section id="nouveautes" class="section">
        <div class="wrap">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Nouveautés</h2>
                    <p class="section-sub">Les derniers produits ajoutés</p>
                </div>
            </div>

            @if ($latestProducts->isEmpty())
                <div class="empty">Aucun produit en ligne pour le moment.</div>
            @else
                <div class="products">
                    @foreach ($latestProducts as $product)
                        @include('shop.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection