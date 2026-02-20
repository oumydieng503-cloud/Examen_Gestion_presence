@extends('layouts.admin')

@section('content')

<h3>Ajouter un utilisateur</h3>

<form action="{{ route('users.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="name" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="mb-3">
        <label>Mot de passe</label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="mb-3">
        <label>Rôle</label>
        <select name="role" class="form-control">
            <option value="admin">Admin</option>
            <option value="enseignant">Enseignant</option>
            <option value="etudiant">Étudiant</option>
        </select>
    </div>
    <div class="mb-3">
    <label>Classe</label>
    <select name="classe_id" class="form-control">
        <option value="">-- Sélectionner --</option>

        @foreach($classes as $classe)
            <option value="{{ $classe->id }}">
                {{ $classe->nom }}
            </option>
        @endforeach

    </select>
</div>



    <button class="btn btn-success">Enregistrer</button>

</form>

@endsection
