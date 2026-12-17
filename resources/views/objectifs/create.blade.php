<?php
@extends('layouts.app')

@section('content')
    <h1>Ajouter un Objectif</h1>

    <form action="{{ route('objectifs.store') }}" method="POST">
        @csrf
        <input type="text" name="titre" placeholder="Titre" required>
        <textarea name="description" placeholder="Description"></textarea>
        <button type="submit">Créer</button>
    </form>
@endsection

?>