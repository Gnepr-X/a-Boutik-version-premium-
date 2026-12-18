@extends('shop.layouts.app')

@section('title', $product->name . ' — A-Boutik')

@section('content')
<div class="wrap">

    <div class="crumbs">
        <a href="{{ route('shop.home') }}">Accueil</a> /
        <a href="{{ route('shop.category', $product->category) }}">{{ $product->category->name }}</a> /
        <span style="color:var(--ink)">{{ $product->name }}</span>
    </div>

    <div class="pdp">

        {{-- Galerie --}}
        <div>
            @php $mainImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first(); @endphp

            <div class="gallery-main">
                @if ($mainImage)
                    <img id="main-image" src="{{ asset($mainImage->image_path) }}" alt="{{ $product->name }}">
                @else
                    📦
                @endif
            </div>

            @if ($product->images->count() > 1)
                <div class="thumbs">
                    @foreach ($product->images as $image)
                        <img src="{{ asset($image->image_path) }}"
                             class="thumb {{ $mainImage && $image->id === $mainImage->id ? 'active' : '' }}"
                             onclick="document.getElementById('main-image').src = this.src; document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active')); this.classList.add('active');">
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Infos --}}
        <div class="pdp-info">
            <a href="{{ route('shop.category', $product->category) }}" class="badge badge-accent">{{ $product->category->name }}</a>
            <h1 class="pdp-title">{{ $product->name }}</h1>

            <p id="display-price" class="pdp-price">{{ number_format($product->base_price, 0, ',', ' ') }} FCFA</p>

            @if ($product->description)
                <p class="pdp-desc">{{ $product->description }}</p>
            @endif

            <form id="add-to-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                @if ($product->has_variants)
                    @if ($sizes->isNotEmpty())
                        <div class="opt-group">
                            <label class="label">Taille</label>
                            <div class="opt-list">
                                @foreach ($sizes as $size)
                                    <button type="button" class="opt size-option" data-size="{{ $size }}">{{ $size }}</button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($colors->isNotEmpty())
                        <div class="opt-group">
                            <label class="label">Couleur</label>
                            <div class="opt-list">
                                @foreach ($colors as $color)
                                    <button type="button" class="opt color-option" data-color="{{ $color }}">{{ $color }}</button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <input type="hidden" name="variant_id" id="selected-variant-id">
                    <p id="variant-feedback" class="stock-line" style="color:var(--ink-soft)">Sélectionnez vos options</p>

                    <script id="variants-data" type="application/json">
                        {!! $product->activeVariants->map(fn ($v) => [
                            'id' => $v->id,
                            'size' => $v->size,
                            'color' => $v->color,
                            'price' => (float) $v->price,
                            'stock' => $v->stock,
                        ])->toJson() !!}
                    </script>
                @else
                    <p class="stock-line" style="color: {{ $product->is_in_stock ? 'var(--ok)' : 'var(--danger)' }}">
                        {{ $product->is_in_stock ? '● ' . $product->stock . ' en stock' : '● Rupture de stock' }}
                    </p>
                @endif

                <div class="buy-row">
                    <div class="qty">
                        <button type="button" onclick="changeQty(-1)">−</button>
                        <input type="number" name="quantity" id="quantity" value="1" min="1">
                        <button type="button" onclick="changeQty(1)">+</button>
                    </div>

                    <button type="submit" id="add-to-cart-btn" class="btn btn-primary"
                            {{ (! $product->has_variants && ! $product->is_in_stock) ? 'disabled' : '' }}>
                        🛒 Ajouter au panier
                    </button>
                </div>
            </form>

            <div class="assure">
                <span>🚚 Livraison à domicile</span>
                <span>💳 Paiement sécurisé par Wave</span>
                <span>💬 Confirmation et suivi par WhatsApp</span>
            </div>
        </div>
    </div>

    {{-- Produits similaires --}}
    @if ($relatedProducts->isNotEmpty())
        <section class="section" style="margin-top:30px">
            <div class="section-head">
                <h2 class="section-title">Vous aimerez aussi</h2>
            </div>
            <div class="products">
                @foreach ($relatedProducts as $related)
                    @include('shop.partials.product-card', ['product' => $related])
                @endforeach
            </div>
        </section>
    @endif
</div>

<script>
    function changeQty(delta) {
        const input = document.getElementById('quantity');
        input.value = Math.max(1, (parseInt(input.value) || 1) + delta);
    }

    // ----- Ajout au panier -----
    document.getElementById('add-to-cart-form').addEventListener('submit', function (e) {
        e.preventDefault();

        const btn = document.getElementById('add-to-cart-btn');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = 'Ajout en cours...';

        fetch('{{ route('shop.cart.add') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: new FormData(this),
        })
        .then(async (response) => {
            const data = await response.json();
            if (! response.ok) throw new Error(data.message || 'Une erreur est survenue.');
            return data;
        })
        .then((data) => {
            document.querySelectorAll('.cart-count-badge').forEach(el => el.textContent = data.cart_count);
            showToast('✓ Produit ajouté au panier');
            btn.innerHTML = originalText;
            btn.disabled = false;
        })
        .catch((error) => {
            showToast(error.message, true);
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    });
</script>

@if ($product->has_variants)
<script>
    const variants = JSON.parse(document.getElementById('variants-data').textContent);
    let selectedSize = null;
    let selectedColor = null;
    const hasSizes = {{ $sizes->isNotEmpty() ? 'true' : 'false' }};
    const hasColors = {{ $colors->isNotEmpty() ? 'true' : 'false' }};

    document.querySelectorAll('.size-option').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.size-option').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            selectedSize = btn.dataset.size;
            updateVariant();
        });
    });

    document.querySelectorAll('.color-option').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.color-option').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            selectedColor = btn.dataset.color;
            updateVariant();
        });
    });

    function updateVariant() {
        if (hasSizes && !selectedSize) return;
        if (hasColors && !selectedColor) return;

        const match = variants.find(v =>
            (!hasSizes || v.size === selectedSize) &&
            (!hasColors || v.color === selectedColor)
        );

        const feedback = document.getElementById('variant-feedback');
        const btn = document.getElementById('add-to-cart-btn');
        const priceDisplay = document.getElementById('display-price');

        if (match) {
            document.getElementById('selected-variant-id').value = match.id;
            priceDisplay.textContent = new Intl.NumberFormat('fr-FR').format(match.price) + ' FCFA';

            if (match.stock > 0) {
                feedback.textContent = '● ' + match.stock + ' en stock';
                feedback.style.color = 'var(--ok)';
                btn.disabled = false;
            } else {
                feedback.textContent = '● Rupture de stock pour cette combinaison';
                feedback.style.color = 'var(--danger)';
                btn.disabled = true;
            }
        } else {
            document.getElementById('selected-variant-id').value = '';
            feedback.textContent = '● Cette combinaison n\'existe pas';
            feedback.style.color = 'var(--danger)';
            btn.disabled = true;
        }
    }

    // Bouton désactivé tant qu'aucune variante n'est choisie
    document.getElementById('add-to-cart-btn').disabled = true;
</script>
@endif
@endsection