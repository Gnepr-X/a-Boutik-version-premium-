@extends('admin.layouts.app')

@section('title', 'Nouvelle catégorie')

@section('content')
    <div class="page-head">
        <div>
            <h1>Nouvelle catégorie</h1>
            <p><a href="{{ route('admin.categories.index') }}" class="link">← Retour aux catégories</a></p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data"
          class="card" style="max-width:640px">
        @csrf
        @include('admin.categories._form')

        <button type="submit" class="btn btn-primary">Créer la catégorie</button>
    </form>
@endsection