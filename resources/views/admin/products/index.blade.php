@extends('admin.layouts.app')

@section('title', 'Produits')

@section('content')
    <div class="page-head">
        <div>
            <h1>Produits</h1>
            <p>{{ $products->total() }} produit(s)</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Nouveau produit</a>
    </div>

    <form method="GET" class="toolbar">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un produit..." class="input">
        <select name="category" class="select">
            <option value="">Toutes les catégories</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-dark">Filtrer</button>
    </form>

    <div class="table-card">
        <div class="table-scroll">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Catégorie</th>
                        <th>Prix de base</th>
                        <th>Stock</th>
                        <th>Statut</th>
                        <th class="right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        @php $img = $product->images()->orderByDesc('is_primary')->orderBy('position')->first(); @endphp
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:14px">
                                    @if ($img)
                                        <img src="{{ asset($img->image_path) }}" class="thumb-sm" alt="">
                                    @else
                                        <div class="thumb-sm">📦</div>
                                    @endif
                                    <div>
                                        <b>{{ $product->name }}</b>
                                        @if ($product->has_variants)
                                            <br><span style="font-size:12px;color:var(--ink-soft)">{{ $product->variants_count }} variante(s)</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td><b>{{ number_format($product->base_price, 0, ',', ' ') }}</b> FCFA</td>
                            <td>
                                @if ($product->has_variants)
                                    <span style="color:var(--ink-soft)">Par variante</span>
                                @else
                                    <span class="badge {{ $product->stock <= 5 ? 'b-danger' : 'b-gray' }}">{{ $product->stock }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($product->is_active)
                                    <span class="badge b-ok">Actif</span>
                                @else
                                    <span class="badge b-gray">Inactif</span>
                                @endif
                                @if ($product->is_featured)
                                    <span class="badge b-accent">★</span>
                                @endif
                            </td>
                            <td class="right">
                                <div class="actions">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="link">Modifier</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                          onsubmit="return confirm('Supprimer ce produit ?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="link link-danger">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Aucun produit trouvé.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top:20px">{{ $products->links() }}</div>
@endsection