@extends('layouts.admin')

@section('content')

<h3>Modifier Utilisateur</h3>

<form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control"
               value="{{ $user->nom }}">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="text" name="email" class="form-control"
               value="{{ $user->email }}">
    </div>
    <div class="mb-3">
        <label>Rôle</label>
        <select name="role" class="form-control">
            <option value="admin" @if($user->role == 'admin') selected @endif>Admin</option>
            <option value="enseignant" @if($user->role == 'enseignant') selected @endif>Enseignant</option>
            <option value="etudiant" @if($user->role == 'etudiant') selected @endif>Étudiant</option>
        </select>
    </div>


    <button class="btn btn-success">Mettre à jour</button>

</form>

@endsection
