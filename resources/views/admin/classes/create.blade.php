@extends('layouts.admin')

@section('content')

    <h3>Ajouter Classe</h3>

    <form action="{{ route('classes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control">
        </div>

        <div class="mb-3">
            <label>Niveau</label>
            <input type="text" name="niveau" class="form-control">
        </div>

        <div class="mb-3">
            <label>Enseignant</label>
            <select name="enseignant_id" class="form-control">
                <option value="">-- Sélectionner --</option>

                @foreach($enseignants as $enseignant)
                    <option value="{{ $enseignant->id }}">
                        {{ $enseignant->name }}
                    </option>
                @endforeach

            </select>
        </div>


        <button class="btn btn-success">Enregistrer</button>

    </form>

@endsection