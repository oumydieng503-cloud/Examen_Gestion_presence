<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\classes;
use App\Models\presences;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {

            $totalEtudiants = User::where('role','etudiant')->count();
            $totalEnseignants = User::where('role','enseignant')->count();
            $totalClasses = classes::count();
            $totalAbsents = presences::where('statut','absent')->count();
            $totalPresences = presences::count();

            // Calcul taux présence
            $tauxPresence = 0;

            if ($totalPresences > 0) {
                $present = presences::where('statut','present')->count();
                $tauxPresence = round(($present / $totalPresences) * 100, 2);
            }

            return view('dashboard.dashboardAdmin', compact(
                'totalEtudiants',
                'totalEnseignants',
                'totalClasses',
                'totalAbsents',
                'tauxPresence'
            ));
        }

        if ($user->role === 'enseignant') {
            return view('dashboard.dashboardEnseignant');
        }

       // if ($user->role === 'etudiant') {
       //     return view('dashboard.dashboardEtudiant');
       // }
      if ($user->role === 'etudiant') {
    return redirect()->route('student.presences');
}



        abort(403);
    }
}
