@extends('admin.layouts.app')

@section('title', 'Commande ' . $order->order_number)

@section('content')
    <div class="page-head">
        <div>
            <h1 style="font-family:ui-monospace,Menlo,monospace;font-size:24px">{{ $order->order_number }}</h1>
            <p>
                <a href="{{ route('admin.orders.index') }}" class="link">← Commandes</a>
                &nbsp;·&nbsp; passée le {{ $order->created_at->format('d/m/Y à H:i') }}
            </p>
        </div>
        @include('admin.partials.status-badge', ['order' => $order])
    </div>

    <div style="display:grid;gap:20px" class="order-grid">
        <style>
            @media (min-width: 1000px) { .order-grid { grid-template-columns: 1.7fr 1fr; align-items: start; } }
        </style>

        {{-- Colonne principale --}}
        <div>

            {{-- Articles --}}
            <div class="table-card">
                <div style="padding:20px 24px 4px"><h2 class="card-title" style="margin:0">Articles commandés</h2></div>
                <div class="table-scroll">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Qté</th>
                                <th>Prix unit.</th>
                                <th class="right">Sous-total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <b>{{ $item->product_name }}</b>
                                        @if ($item->variant_label)
                                            <br><span style="font-size:12px;color:var(--ink-soft)">{{ $item->variant_label }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                                    <td class="right"><b>{{ number_format($item->subtotal, 0, ',', ' ') }} FCFA</b></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="padding:16px 24px;text-align:right;font-size:18px;font-weight:800;border-top:1px solid var(--line)">
                    Total : {{ number_format($order->total_amount, 0, ',', ' ') }} FCFA
                </div>
            </div>

            {{-- Preuve de paiement --}}
            <div class="card">
                <h2 class="card-title">Preuve de paiement Wave</h2>

                @if ($order->payment)
                    <img src="{{ asset($order->payment->proof_image) }}" class="proof" alt="Preuve de paiement"
                         onclick="window.open(this.src, '_blank')">

                    @if ($order->payment->wave_reference)
                        <p style="font-size:14px;margin-top:14px;color:var(--ink-soft)">
                            Référence communiquée : <b class="mono" style="color:var(--ink)">{{ $order->payment->wave_reference }}</b>
                        </p>
                    @endif

                    @if ($order->payment->status === 'validated')
                        <div class="alert alert-ok" style="margin:16px 0 0">
                            ✓ Validé par {{ $order->payment->validator?->name }} le {{ $order->payment->validated_at->format('d/m/Y H:i') }}
                        </div>
                    @elseif ($order->payment->status === 'rejected')
                        <div class="alert alert-danger" style="margin:16px 0 0">
                            ✗ Rejeté — motif : {{ $order->payment->rejection_reason }}
                        </div>
                    @endif

                    @if ($order->status === 'awaiting_validation')
                        <div style="display:flex;gap:12px;margin-top:20px;flex-wrap:wrap">
                            <form method="POST" action="{{ route('admin.orders.validate', $order) }}"
                                  onsubmit="return confirm('Confirmer la validation de ce paiement ?');">
                                @csrf
                                <button type="submit" class="btn btn-success">✓ Valider le paiement</button>
                            </form>

                            <button type="button" class="btn btn-danger"
                                    onclick="document.getElementById('reject-modal').classList.remove('hidden')">
                                ✗ Rejeter le paiement
                            </button>
                        </div>

                        {{-- Modal de rejet --}}
                        <div id="reject-modal" class="modal-bg hidden">
                            <div class="modal">
                                <h3 class="card-title">Motif du rejet</h3>
                                <form method="POST" action="{{ route('admin.orders.reject', $order) }}">
                                    @csrf
                                    <textarea name="rejection_reason" rows="3" required class="textarea"
                                              placeholder="ex: Le montant envoyé ne correspond pas au total de la commande"></textarea>
                                    <p class="hint">Ce motif sera envoyé au client sur WhatsApp.</p>
                                    <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px">
                                        <button type="button" class="btn btn-ghost"
                                                onclick="document.getElementById('reject-modal').classList.add('hidden')">Annuler</button>
                                        <button type="submit" class="btn btn-danger">Confirmer le rejet</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                @else
                    <p style="color:var(--ink-soft);font-size:14px">Aucune preuve de paiement envoyée pour l'instant.</p>
                @endif
            </div>

            {{-- Suivi logistique --}}
            @if (in_array($order->status, ['confirmed', 'shipped']))
                <div class="card">
                    <h2 class="card-title">Suivi logistique</h2>
                    <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                        @csrf
                        @if ($order->status === 'confirmed')
                            <button type="submit" name="status" value="shipped" class="btn btn-info">🚚 Marquer comme expédiée</button>
                        @else
                            <button type="submit" name="status" value="delivered" class="btn btn-primary">📦 Marquer comme livrée</button>
                        @endif
                    </form>
                    <p class="hint" style="margin-top:12px">Le client est prévenu automatiquement sur WhatsApp.</p>
                </div>
            @endif
        </div>

        {{-- Colonne client --}}
        <div>
            <div class="card">
                <h2 class="card-title">Client</h2>
                <div class="kv"><span>Nom</span><span><b>{{ $order->customer_name }}</b></span></div>
                <div class="kv"><span>Téléphone</span><span>{{ $order->customer_phone }}</span></div>
                @if ($order->customer_city)
                    <div class="kv"><span>Ville</span><span>{{ $order->customer_city }}</span></div>
                @endif
                <div class="kv" style="display:block">
                    <span style="display:block;margin-bottom:4px">Adresse</span>
                    <span>{{ $order->customer_address }}</span>
                </div>
                @if ($order->customer_notes)
                    <div class="kv" style="display:block">
                        <span style="display:block;margin-bottom:4px">Notes</span>
                        <span>{{ $order->customer_notes }}</span>
                    </div>
                @endif
            </div>

            @if (! in_array($order->status, ['delivered', 'cancelled']))
                <div class="card">
                    <form method="POST" action="{{ route('admin.orders.cancel', $order) }}"
                          onsubmit="return confirm('Annuler cette commande ? Le stock réservé sera restauré.');">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-block" style="color:var(--danger)">Annuler cette commande</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection