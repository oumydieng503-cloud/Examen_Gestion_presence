@extends('layouts.admin')

@section('content')

<h3>Modifier Classe</h3>

<form action="{{ route('classes.update', $classe->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control"
               value="{{ $classe->nom }}">
    </div>

    <div class="mb-3">
        <label>Niveau</label>
        <input type="text" name="niveau" class="form-control"
               value="{{ $classe->niveau }}">
    </div>

    <div class="mb-3">
        <label>Enseignant</label>
        <select name="enseignant_id" class="form-control">
            <option value="">-- Aucun enseignant --</option>

            @foreach($enseignant as $enseignants)
                <option value="{{ $enseignants->id }}"
                    @if($classe->enseignants->contains($enseignants->id)) selected @endif>
                    {{ $enseignant->name }}
                </option>
            @endforeach

        </select>
    </div>

    <button class="btn btn-success">Mettre à jour</button>

</form>

@endsection
