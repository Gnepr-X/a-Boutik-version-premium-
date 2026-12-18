<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administration') — A-Boutik</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin">
    @php $pendingCount = \App\Models\Order::where('status', 'awaiting_validation')->count(); @endphp

    <div class="shell">
        <aside class="side">
            <div class="brand">
                A<i>·</i>Boutik
                <small>Administration</small>
            </div>

            <nav class="nav">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    📊 Tableau de bord
                </a>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    🧾 Commandes
                    @if ($pendingCount > 0)<span class="count">{{ $pendingCount }}</span>@endif
                </a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    📦 Produits
                </a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    🗂️ Catégories
                </a>
            </nav>

            <div class="side-foot">
                <p class="who">{{ auth('admin')->user()->name }}</p>
                <div class="row">
                    <a href="{{ route('shop.home') }}" target="_blank">Voir la boutique ↗</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit">Déconnexion</button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="main">
            @if (session('success'))<div class="alert alert-ok">✓ {{ session('success') }}</div>@endif
            @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

            @yield('content')
        </main>
    </div>
</body>
</html>