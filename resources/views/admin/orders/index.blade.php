@extends('admin.layouts.app')

@section('title', 'Commandes')

@section('content')
    <div class="page-head">
        <div>
            <h1>Commandes</h1>
            <p>{{ $orders->total() }} commande(s) {{ request('status') ? 'pour ce filtre' : 'au total' }}</p>
        </div>
    </div>

    <div class="pills">
        <a href="{{ route('admin.orders.index') }}" class="pill {{ ! request('status') ? 'active' : '' }}">Toutes</a>
        @foreach (['pending' => 'En attente paiement', 'awaiting_validation' => 'À valider', 'confirmed' => 'Confirmées', 'shipped' => 'Expédiées', 'delivered' => 'Livrées', 'rejected' => 'Rejetées', 'cancelled' => 'Annulées'] as $key => $label)
            <a href="{{ route('admin.orders.index', ['status' => $key]) }}" class="pill {{ request('status') === $key ? 'active' : '' }}">
                {{ $label }} ({{ $statusCounts[$key] ?? 0 }})
            </a>
        @endforeach
    </div>

    <form method="GET" class="toolbar">
        @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <input type="text" name="search" value="{{ request('search') }}" placeholder="N° de commande, nom, téléphone..." class="input">
        <button type="submit" class="btn btn-dark">Rechercher</button>
    </form>

    <div class="table-card">
        <div class="table-scroll">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>N° commande</th>
                        <th>Client</th>
                        <th>Téléphone</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th class="right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr class="{{ $order->status === 'awaiting_validation' ? 'hl' : '' }}">
                            <td class="mono">{{ $order->order_number }}</td>
                            <td><b>{{ $order->customer_name }}</b></td>
                            <td>{{ $order->customer_phone }}</td>
                            <td><b>{{ number_format($order->total_amount, 0, ',', ' ') }}</b> FCFA</td>
                            <td>@include('admin.partials.status-badge', ['order' => $order])</td>
                            <td style="color:var(--ink-soft)">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="right"><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-ghost btn-sm">Voir</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty">Aucune commande.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top:20px">{{ $orders->links() }}</div>
@endsection