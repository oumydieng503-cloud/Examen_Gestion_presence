@extends('layouts.admin')

@section('content')

    <h3>Liste des Matières</h3>

    <a href="{{ route('matieres.create') }}" class="btn btn-primary mb-3">
        Ajouter Matière
    </a>

    <table class="table table-bordered">
        <tr>
            <th>Nom</th>
            <th>Classe</th>
            <th>Enseignant</th>
            <th>Action</th>
        </tr>

        @foreach($matieres as $matiere)
            <tr>
                <td>{{ $matiere->nom }}</td>
                <td>{{ $matiere->classes?->nom ?? 'Aucune classe' }}</td>
                <td>
                    @if($matiere->enseignants->count())
                        @foreach($matiere->enseignants as $enseignant)
                            {{ $enseignant->name }}
                        @endforeach
                    @else
                        Non affecté
                    @endif
                </td>

                <td>
                    <a href="{{ route('matieres.edit', $matiere->id) }}" class="btn btn-warning btn-sm edit-btn">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    <form action="{{ route('matieres.destroy', $matiere->id) }}" method="POST" class="d-inline delete-form">
                        @csrf
                        @method('DELETE')

                        <button type="button" class="btn btn-danger btn-sm delete-btn">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            //  Suppression
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function () {

                    let form = this.closest('.delete-form');

                    Swal.fire({
                        title: 'Êtes-vous sûr ?',
                        text: "Cette action est irréversible !",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Oui, supprimer',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // 🟡 Modification
            document.querySelectorAll('.edit-btn').forEach(button => {
                button.addEventListener('click', function (e) {

                    e.preventDefault();
                    let url = this.getAttribute('href');

                    Swal.fire({
                        title: 'Voulez-vous modifier cette matière ?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Oui, modifier',
                        cancelButtonText: 'Annuler',
                        confirmButtonColor: '#3085d6'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = url;
                        }
                    });
                });
            });

        });
    </script>
@endpush