@extends('layouts.admin')

@section('content')

<h3>Liste des Présences</h3>

<table class="table table-bordered">
    <tr>
        <th>Date</th>
        <th>Étudiant</th>
        <th>Matière</th>
        <th>Enseignant</th>
        <th>Classe</th>
        <th>Statut</th>
    </tr>

    @foreach($presence as $presences)
    <tr>
        <td>{{ $presences->date }}</td>
        <td>{{ $presences->etudiant->user->name ?? '-' }}</td>
        <td>{{ $presences->matiere->nom ?? '-' }}</td>
        <td>{{ $presences->enseignant->name ?? '-' }}</td>
        <td>{{ $presences->etudiant->classe->nom ?? '-' }}</td>
        <td>
            @if($presences->statut == 'present')
                <span class="badge bg-success">Présent</span>
            @else
                <span class="badge bg-danger">Absent</span>
            @endif
        </td>
    </tr>
    @endforeach

</table>

@endsection
