@extends('layouts.admin')

@section('content')

<h3>Modifier Matière</h3>

<form action="{{ route('matieres.update', $matiere->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control"
               value="{{ $matiere->nom }}" required>
    </div>

    <div class="mb-3">
        <label>Classe</label>
        <select name="classe_id" class="form-control" required>
            @foreach($classe as $classes)
                <option value="{{ $classes->id }}"
                    {{ $matiere->classe_id == $classes->id ? 'selected' : '' }}>
                    {{ $classes->nom }}
                </option>
            @endforeach
        </select>
    </div>
 <div class="mb-3">
        <label>Enseignant</label>
        <select name="enseignant_id" class="form-control" required>
            @foreach($enseignant as $enseignants)
                <option value="{{ $enseignants->id }}"
                    {{ $matiere->enseignants->contains($enseignants->id) ? 'selected' : '' }}>
                    {{ $enseignants->name }}
                </option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-primary">Mettre à jour</button>
    <a href="{{ route('matieres.index') }}" class="btn btn-secondary">
        Annuler
    </a>

</form>

@endsection
