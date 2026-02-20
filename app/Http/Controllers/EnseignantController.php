<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\classes;
use App\Models\matieres;
use App\Models\presences;
use App\Models\etudiants;
use Carbon\Carbon;

class EnseignantController extends Controller
{
    public function classes()
    {
        $enseignant = auth()->user();

        $classes = $enseignant->classes;

        return view('enseignant.classes', compact('classes'));
    }
    public function etudiants($id)
    {
        $classe = classes::with('etudiants.user')->findOrFail($id);

        return view('enseignant.etudiants', compact('classe'));
    }
    public function formPresence($id)
    {
        $classe = \App\Models\classes::with('etudiants.user')->findOrFail($id);

        $matieres = matieres::where('classe_id', $id)->get();

        return view('enseignant.presence', compact('classe', 'matieres'));
    }
   public function storePresence(Request $request)
{
    foreach ($request->presences as $etudiant_id => $statut) {

        presences::updateOrCreate(
            [
                'date' => $request->date,
                'etudiant_id' => $etudiant_id,
                'matiere_id' => $request->matiere_id,
            ],
            [
                'enseignant_id' => auth()->id(),
                'statut' => $statut,
            ]
        );
    }

    return redirect()->route('enseignant.historique')
        ->with('success', 'Présence enregistrée');
}



    public function editPresence($classe_id, $date, $matiere_id)
    {
        $classe = \App\Models\classes::with('etudiants.user')->findOrFail($classe_id);

        $presences = \App\Models\presences::where('date', $date)
            ->where('matiere_id', $matiere_id)
            ->get()
            ->keyBy('etudiant_id');

        return view('enseignant.editPresence', compact('classe', 'presences', 'date', 'matiere_id'));
    }
    public function historique()
    {
        $presences = \App\Models\presences::with('etudiant.user', 'matiere', 'etudiant.classe')
            ->where('enseignant_id', auth()->id())
            ->orderBy('date', 'desc')
            ->get();

        return view('enseignant.historique', compact('presences'));
    }
    public function exportAbsents($date, $matiere_id)
    {
        $absents = \App\Models\presences::with('etudiant.user')
            ->where('date', $date)
            ->where('matiere_id', $matiere_id)
            ->where('statut', 'absent')
            ->get();

        $filename = "absents_$date.csv";

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($absents) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Nom', 'Email']);

            foreach ($absents as $absence) {
                fputcsv($file, [
                    $absence->etudiant->user->name,
                    $absence->etudiant->user->email
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }



}
