@extends('layouts.teacher')

@section('content')

    <h3>Mes Classes</h3>

    <table class="table table-bordered">
        <tr>
            <th>Nom</th>
            <th>Niveau</th>
            <th>Action</th>
        </tr>

        @foreach($classes as $classe)
    <tr>
        <td>{{ $classe->nom }}</td>
        <td>{{ $classe->niveau }}</td>
        <td>
            <a href="{{ route('enseignant.etudiants', $classe->id) }}"
   class="btn btn-primary btn-sm">
    Voir Étudiants
</a>

        </td>
    </tr>
@endforeach


    </table>

@endsection