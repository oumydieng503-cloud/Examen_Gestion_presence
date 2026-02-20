@extends('layouts.admin')

@section('content')

<h3>Ajouter Matière</h3>

<form action="{{ route('matieres.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control">
    </div>

    <select name="classe_id" class="form-control" required>
    <option value="">-- Sélectionner une classe --</option>
    @foreach($classe as $classes)
        <option value="{{ $classes->id }}">{{ $classes->nom }}</option>
    @endforeach
</select>
<div class="mb-3">
    <label>Enseignant</label>
    <select name="enseignant_id" class="form-control">
        <option value="">-- Sélectionner un enseignant --</option>

        @foreach($enseignant as $enseignants)
            <option value="{{ $enseignants->id }}">
                {{ $enseignants->name }}
            </option>
        @endforeach
    </select>
</div>


    <button class="btn btn-success">Enregistrer</button>

</form>

@endsection
