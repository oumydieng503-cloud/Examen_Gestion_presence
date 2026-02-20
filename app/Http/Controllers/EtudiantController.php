<?php

namespace App\Http\Controllers;

use App\Models\presences;
use Illuminate\Http\Request;
use App\Models\classes;
use App\Models\etudiants;

class EtudiantController extends Controller
{
    public function presences()
{
    $etudiant = auth()->user()->etudiant;

    if (!$etudiant) {
        abort(403, 'Utilisateur non associé à un étudiant.');
    }

    $presences = presences::with('matiere')
        ->where('etudiant_id', $etudiant->id)
        ->orderBy('date', 'desc')
        ->get();

    $total = $presences->count();
    $absents = $presences->where('statut', 'absent')->count();
    $present = $presences->where('statut', 'present')->count();

    $taux = $total > 0 ? round(($present / $total) * 100, 2) : 0;

    return view('etudiants.presences', compact(
        'presences',
        'absents',
        'taux'
    ));
}
    public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required',
        'classe_id' => 'required'
    ]);

    etudiants::create([
        'user_id' => $request->user_id,
        'classe_id' => $request->classe_id
    ]);

    return redirect()->route('etudiants.index');
}

}
