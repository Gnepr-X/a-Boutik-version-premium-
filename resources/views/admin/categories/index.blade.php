@extends('admin.layouts.app')

@section('title', 'Catégories')

@section('content')
    <div class="page-head">
        <div>
            <h1>Catégories</h1>
            <p>{{ $categories->count() }} catégorie(s) au total</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Nouvelle catégorie</a>
    </div>

    <div class="table-card">
        <div class="table-scroll">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Catégorie</th>
                        <th>Produits</th>
                        <th>Position</th>
                        <th>Statut</th>
                        <th class="right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:14px">
                                    @if ($category->image)
                                        <img src="{{ asset($category->image) }}" class="thumb-sm" alt="">
                                    @else
                                        <div class="thumb-sm">🗂️</div>
                                    @endif
                                    <b>{{ $category->name }}</b>
                                </div>
                            </td>
                            <td>{{ $category->products_count }}</td>
                            <td>{{ $category->position }}</td>
                            <td>
                                @if ($category->is_active)
                                    <span class="badge b-ok">Active</span>
                                @else
                                    <span class="badge b-gray">Inactive</span>
                                @endif
                            </td>
                            <td class="right">
                                <div class="actions">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="link">Modifier</a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                          onsubmit="return confirm('Supprimer cette catégorie ?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="link link-danger">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">Aucune catégorie. Créez la première !</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection