@extends('layouts.teacher')

@section('content')

<h3>Historique des Présences</h3>

<table class="table table-bordered">
    <tr>
        <th>Date</th>
        <th>Classe</th>
        <th>Étudiant</th>
        <th>Matière</th>
        <th>Statut</th>
    </tr>

    @foreach($presences as $presence)
    <tr>
        <td>{{ $presence->date }}</td>
        <td>{{ $presence->etudiant->classe->nom }}</td>
        <td>{{ $presence->etudiant->user->name }}</td>
        <td>{{ $presence->matiere->nom }}</td>
        <td>
            @if($presence->statut == 'present')
                <span class="badge bg-success">Présent</span>
            @else
                <span class="badge bg-danger">Absent</span>
            @endif
        </td>
    </tr>
    @endforeach

</table>

@endsection
