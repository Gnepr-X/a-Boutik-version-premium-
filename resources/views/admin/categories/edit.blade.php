@extends('admin.layouts.app')

@section('title', 'Modifier catégorie')

@section('content')
    <div class="page-head">
        <div>
            <h1>Modifier : {{ $category->name }}</h1>
            <p><a href="{{ route('admin.categories.index') }}" class="link">← Retour aux catégories</a></p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data"
          class="card" style="max-width:640px">
        @csrf @method('PUT')
        @include('admin.categories._form')

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
@endsection