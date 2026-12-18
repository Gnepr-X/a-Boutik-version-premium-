<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'A-Boutik')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="shop">

    @php
        $cartCount = collect(session('cart', []))->sum('quantity');
        $navCategories = $categories ?? \App\Models\Category::where('is_active', true)->orderBy('position')->get();
        $currentCategoryId = isset($category) ? $category->id : null;
    @endphp

    <div class="announce">
        🚚 Livraison rapide &nbsp;·&nbsp; 💳 Paiement par <b>Wave</b> &nbsp;·&nbsp; 💬 Suivi de commande sur <b>WhatsApp</b>
    </div>

    <header class="site-header">
        <div class="wrap">
            <div class="header-row">
                <a href="{{ route('shop.home') }}" class="logo">A<i>·</i>Boutik</a>

                <nav class="nav-links">
                    <a href="{{ route('shop.home') }}" class="{{ request()->routeIs('shop.home') ? 'active' : '' }}">Accueil</a>
                    @foreach ($navCategories->take(6) as $cat)
                        <a href="{{ route('shop.category', $cat) }}" class="{{ $currentCategoryId === $cat->id ? 'active' : '' }}">{{ $cat->name }}</a>
                    @endforeach
                </nav>

                <a href="{{ route('shop.cart') }}" class="cart-btn">
                    🛒 <span>Panier</span>
                    <span class="cart-count-badge">{{ $cartCount }}</span>
                </a>
            </div>
        </div>

        {{-- Catégories sur mobile --}}
        <div class="chips-row">
            <a href="{{ route('shop.home') }}" class="chip {{ request()->routeIs('shop.home') ? 'active' : '' }}">Tout</a>
            @foreach ($navCategories as $cat)
                <a href="{{ route('shop.category', $cat) }}" class="chip {{ $currentCategoryId === $cat->id ? 'active' : '' }}">{{ $cat->name }}</a>
            @endforeach
        </div>
    </header>

    <main>
        @if (session('success') || session('error'))
            <div class="wrap" style="padding-top:20px">
                @if (session('success'))<div class="alert alert-ok" style="margin-bottom:0">{{ session('success') }}</div>@endif
                @if (session('error'))<div class="alert alert-danger" style="margin-bottom:0">{{ session('error') }}</div>@endif
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap">
            <div class="footer-grid">
                <div>
                    <p class="logo" style="color:#fff;margin-bottom:10px">A<i>·</i>Boutik</p>
                    <p style="max-width:320px;line-height:1.6">Votre boutique en ligne, toutes catégories. Commandez en quelques clics, payez par Wave, suivez tout sur WhatsApp.</p>
                </div>
                <div>
                    <h4>Catégories</h4>
                    <div class="footer-links">
                        @foreach ($navCategories->take(5) as $cat)
                            <a href="{{ route('shop.category', $cat) }}">{{ $cat->name }}</a>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h4>Infos</h4>
                    <div class="footer-links">
                        <a href="{{ route('shop.cart') }}">Mon panier</a>
                        <span>Paiement : Wave</span>
                        <span>Notifications : WhatsApp</span>
                    </div>
                </div>
            </div>
            <p class="copyright">&copy; {{ date('Y') }} A-Boutik. Tous droits réservés.</p>
        </div>
    </footer>

    <div id="toast" class="toast"></div>

    <script>
        window.showToast = function (message, isError = false) {
            const t = document.getElementById('toast');
            t.textContent = message;
            t.classList.toggle('error', isError);
            t.classList.add('show');
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => t.classList.remove('show'), 2600);
        };
    </script>
</body>
</html>