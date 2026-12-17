<?php
@extends('layouts.app')

@section('content')
    <h1>Modifier l Objectif</h1>

    <form action="{{ route('objectifs.update', $objectif) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="titre" value="{{ $objectif->titre }}" required>
        <textarea name="description">{{ $objectif->description }}</textarea>
        <button type="submit">Mettre à jour</button>
    </form>
@endsection

?>