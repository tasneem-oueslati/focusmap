<?php
@extends('layouts.app')

@section('content')
    <h1>Mes Objectifs</h1>

    <a href="{{ route('objectifs.create') }}">➕ Ajouter un Objectif</a>

    @foreach($objectifs as $objectif)
        <div>
            <h3>{{ $objectif->titre }}</h3>
            <p>{{ $objectif->description }}</p>
            <a href="{{ route('objectifs.edit', $objectif) }}">✏️ Modifier</a>
            <form action="{{ route('objectifs.destroy', $objectif) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">🗑️ Supprimer</button>
            </form>
        </div>
        <hr>
    @endforeach
@endsection

?>