@extends('admin.layouts.app')

@section('title', 'Nouveau produit')

@section('content')
    @php $product = null; @endphp

    <div class="page-head">
        <div>
            <h1>Nouveau produit</h1>
            <p><a href="{{ route('admin.products.index') }}" class="link">← Retour aux produits</a></p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" id="product-form" class="card">
        @csrf
        @include('admin.products._form')

        <button type="submit" class="btn btn-primary" style="margin-top:8px">Créer le produit</button>
    </form>

    @include('admin.products._form_scripts')
@endsection