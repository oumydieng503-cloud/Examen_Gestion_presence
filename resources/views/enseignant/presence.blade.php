@extends('layouts.teacher')

@section('content')

<h3>Marquer Présences - {{ $classe->nom }}</h3>

<form action="{{ route('enseignant.presence.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Date</label>
        <input type="date" name="date" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Matière</label>
        <select name="matiere_id" class="form-control" required>
            @foreach($matieres as $matiere)
                <option value="{{ $matiere->id }}">
                    {{ $matiere->nom }}
                </option>
            @endforeach
        </select>
    </div>

    <table class="table table-bordered">
        <tr>
            <th>Nom</th>
            <th>Présent</th>
            <th>Absent</th>
        </tr>

        @foreach($classe->etudiants as $etudiant)
        <tr>
            <td>{{ $etudiant->user->name }}</td>
            <td>
                <input type="radio"
                       name="presences[{{ $etudiant->id }}]"
                       value="present" required>
            </td>
            <td>
                <input type="radio"
                       name="presences[{{ $etudiant->id }}]"
                       value="absent">
            </td>
        </tr>
        @endforeach
    </table>

    <button class="btn btn-primary">Enregistrer</button>

</form>

@endsection
