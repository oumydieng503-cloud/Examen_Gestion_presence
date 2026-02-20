<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\matieres;
use App\Models\classes;
use App\Models\User;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    public function index()
    {
        $matieres = matieres::with('enseignants')->get();

        $enseignants = User::where('role', 'enseignant')->get();

        return view('admin.matieres.index', compact('matieres', 'enseignants'));
    }
    public function create()
{
    $classe = classes::all();
    $enseignant = User::where('role','enseignant')->get();

    return view('admin.matieres.create',
        compact('classe','enseignant'));
}

    public function store(Request $request)
{
    $request->validate([
        'nom' => 'required',
        'classe_id' => 'required',
        'enseignant_id' => 'required'
    ]);

    $matiere = matieres::create([
        'nom' => $request->nom,
        'classe_id' => $request->classe_id
    ]);

    //Lier enseignant à la matière
    $matiere->enseignants()->attach($request->enseignant_id);

    return redirect()->route('matieres.index')
        ->with('success','Matière créée avec succès');
}
    public function destroy(matieres $matiere)
    {
        $matiere->delete();
        return back();
    }
    public function edit(matieres $matiere)
    {
        $classe = classes::all();
        $enseignant = User::where('role', 'enseignant')->get();
        return view('admin.matieres.edit', compact('matiere', 'classe', 'enseignant'));
    }
    public function update(Request $request, matieres $matiere)
    {
        $request->validate([
            'nom' => 'required',
            'classe_id' => 'required|exists:classes,id',
            'enseignant_id' => 'required'
        ]);

        $matiere->update([
            'nom' => $request->nom,
            'classe_id' => $request->classe_id
        ]);
        $matiere->enseignants()->sync([$request->enseignant_id]);


        return redirect()->route('matieres.index')
            ->with('success', 'Matière modifiée avec succès');
    }
    public function affecterEnseignant(Request $request)
    {
        $request->validate([
            'enseignant_id' => 'required',
            'matiere_id' => 'required'
        ]);

        $enseignant = User::findOrFail($request->enseignant_id);

        $enseignant->matieres()->syncWithoutDetaching([
            $request->matiere_id
        ]);

        return back()->with('success', 'Enseignant affecté à la matière');
    }


}
