@extends('layouts.admin')

@section('content')

    <h3>Liste des Classes</h3>

    <a href="{{ route('classes.create') }}" class="btn btn-primary mb-3">
        Ajouter Classe
    </a>

    <table class="table table-bordered">
        <tr>
            <th>Nom</th>
            <th>Niveau</th>
            <th>Enseignant</th>
            <th>Action</th>
        </tr>

        @foreach($classe as $classe)
            <tr>
                <td>{{ $classe->nom }}</td>
                <td>{{ $classe->niveau }}</td>
                {{-- <td>{{ $classe->enseignant->name ?? 'Non affecté' }}</td>- --}}
                <td>
                    @if($classe->enseignants->count())
                        @foreach($classe->enseignants as $enseignant)
                            {{ $enseignant->name }}
                        @endforeach
                    @else
                        Non affecté
                    @endif
                </td>

                <td>
                    <form action="{{ route('classes.destroy', $classe->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Supprimer</button>
                    </form>
                    <a href="{{ route('classes.edit', $classe->id) }}" class="btn btn-warning btn-sm">
                        Modifier
                    </a>

                </td>
            </tr>
        @endforeach

    </table>

@endsection