@extends('admin.layouts.app')

@section('title', 'Tableau de bord')

@section('content')
    <div class="page-head">
        <div>
            <h1>Bonjour, {{ auth('admin')->user()->name }} 👋</h1>
            <p>Voici l'activité de votre boutique.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Nouveau produit</a>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="ico">🧾</div>
            <p>Commandes totales</p>
            <b>{{ $stats['total_orders'] }}</b>
        </div>
        <div class="stat warn">
            <div class="ico">⏳</div>
            <p>Paiements à valider</p>
            <b>{{ $stats['pending_validation'] }}</b>
            @if ($stats['pending_validation'] > 0)
                <a href="{{ route('admin.orders.index', ['status' => 'awaiting_validation']) }}" class="link" style="margin-top:8px;display:inline-block">Traiter →</a>
            @endif
        </div>
        <div class="stat ok">
            <div class="ico">✅</div>
            <p>Commandes confirmées</p>
            <b>{{ $stats['confirmed_orders'] }}</b>
        </div>
        <div class="stat">
            <div class="ico">💰</div>
            <p>Chiffre d'affaires confirmé</p>
            <b class="sm">{{ number_format($stats['revenue_confirmed'], 0, ',', ' ') }} FCFA</b>
        </div>
    </div>

    <div class="two">
        {{-- Dernières commandes --}}
        <div class="table-card">
            <div style="padding:20px 24px 4px;display:flex;justify-content:space-between;align-items:center">
                <h2 class="card-title" style="margin:0">Dernières commandes</h2>
                <a href="{{ route('admin.orders.index') }}" class="link">Tout voir →</a>
            </div>
            <div class="table-scroll">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Client</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="mono">{{ $order->order_number }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td><b>{{ number_format($order->total_amount, 0, ',', ' ') }}</b> FCFA</td>
                                <td>@include('admin.partials.status-badge', ['order' => $order])</td>
                                <td class="right"><a href="{{ route('admin.orders.show', $order) }}" class="link">Voir</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty">Aucune commande pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{-- Répartition par statut --}}
            <div class="card">
                <h2 class="card-title">Commandes par statut</h2>
                @php
                    $labels = [
                        'pending' => 'En attente paiement',
                        'awaiting_validation' => 'À valider',
                        'confirmed' => 'Confirmées',
                        'shipped' => 'Expédiées',
                        'delivered' => 'Livrées',
                        'rejected' => 'Rejetées',
                        'cancelled' => 'Annulées',
                    ];
                    $max = max(1, $ordersByStatus->max() ?? 1);
                @endphp
                @foreach ($labels as $key => $label)
                    @php $n = $ordersByStatus[$key] ?? 0; @endphp
                    <div class="bar-row">
                        <div class="top"><span>{{ $label }}</span><span>{{ $n }}</span></div>
                        <div class="bar"><i style="width: {{ ($n / $max) * 100 }}%"></i></div>
                    </div>
                @endforeach
            </div>

            {{-- Stock faible --}}
            <div class="card">
                <h2 class="card-title">⚠️ Stock faible (≤ 5)</h2>
                @if ($lowStockProducts->isEmpty())
                    <p style="color:var(--ink-soft);font-size:14px">Aucun produit en stock faible.</p>
                @else
                    @foreach ($lowStockProducts as $product)
                        <div class="kv">
                            <a href="{{ route('admin.products.edit', $product) }}" style="font-weight:600">{{ $product->name }}</a>
                            <span class="badge b-danger">{{ $product->stock }}</span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
@endsection