@extends('admin.layouts.app')

@section('title', 'Modifier produit')

@section('content')
    <div class="page-head">
        <div>
            <h1>Modifier : {{ $product->name }}</h1>
            <p><a href="{{ route('admin.products.index') }}" class="link">← Retour aux produits</a></p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" id="product-form" class="card">
        @csrf @method('PUT')
        @include('admin.products._form')

        <button type="submit" class="btn btn-primary" style="margin-top:8px">Enregistrer</button>
    </form>

    @include('admin.products._form_scripts')
@endsection