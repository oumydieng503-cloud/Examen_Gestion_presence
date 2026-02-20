@extends('layouts.admin')

@section('content')

<h3>Liste des utilisateurs</h3>

<a href="{{ route('users.create') }}" class="btn btn-primary mb-3">
    Ajouter utilisateur
</a>

<table class="table table-bordered">
    <tr>
        <th>Nom</th>
        <th>Email</th>
        <th>Rôle</th>
        <th>Action</th>
    </tr>

    @foreach($users as $user)
    <tr>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->role }}</td>
        <td>
            <form action="{{ route('users.destroy',$user->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Supprimer</button>
            </form>
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                Modifier
        </td>
    </tr>
    @endforeach
</table>

@endsection
