@extends('layouts.teacher')

@section('content')

<h3>Modifier Présence - {{ $date }}</h3>

<form action="{{ route('enseignant.presence.store') }}" method="POST">
    @csrf

    <input type="hidden" name="date" value="{{ $date }}">
    <input type="hidden" name="matiere_id" value="{{ $matiere_id }}">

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
                    value="present"
                    {{ isset($presences[$etudiant->id]) && $presences[$etudiant->id]->statut == 'present' ? 'checked' : '' }}>
            </td>
            <td>
                <input type="radio"
                    name="presences[{{ $etudiant->id }}]"
                    value="absent"
                    {{ isset($presences[$etudiant->id]) && $presences[$etudiant->id]->statut == 'absent' ? 'checked' : '' }}>
            </td>
        </tr>
        @endforeach
    </table>

    <button class="btn btn-warning">Mettre à jour</button>

</form>

@endsection
