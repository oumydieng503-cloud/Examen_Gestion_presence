@extends('layouts.teacher')

@section('content')

<h3>Étudiants - Classe {{ $classe->nom }}</h3>

<table class="table table-bordered">
    <tr>
        <th>Nom</th>
        <th>Email</th>
        <th>Matricule</th>
        <th>Action</th>
    </tr>

    @foreach($classe->etudiants as $etudiant)
    <tr>
        <td>{{ $etudiant->user->name }}</td>
        <td>{{ $etudiant->user->email }}</td>
        <td>{{ $etudiant->matricule }}</td>
        <td>
           <a href="{{ route('enseignant.presence.form', $classe->id) }}"
   class="btn btn-success btn-sm">
   Marquer Présences
</a>

        </td>
    </tr>
    @endforeach

</table>

@endsection
