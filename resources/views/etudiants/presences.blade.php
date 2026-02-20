@extends('layouts.student')

@section('content')

<h3>Mes Présences</h3>

<div class="row mb-4">

    <div class="col-md-6">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h5>Absences</h5>
                <h3>{{ $absents }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5>Taux de Présence</h5>
                <h3>{{ $taux }}%</h3>
            </div>
        </div>
    </div>

</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Date</th>
            <th>Matière</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
        @foreach($presences as $presence)
        <tr>
            <td>{{ $presence->date }}</td>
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
    </tbody>
</table>

@endsection
