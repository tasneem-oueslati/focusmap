@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-4">Nouvel objectif</h1>
                <form method="POST" action="{{ route('goals.store') }}">
                    @include('goals._form')
                    <button type="submit" class="btn btn-primary">Créer l'objectif</button>
                    <a href="{{ route('goals.index') }}" class="btn btn-link">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
