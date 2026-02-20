<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\classes;
use App\Models\User;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    public function index()
    {
        $classe = classes::with('enseignants')->get();
        return view('admin.classes.index', compact('classe'));
    }

    public function create()
    {
        $enseignants = User::where('role', 'enseignant')->get();
        return view('admin.classes.create', compact('enseignants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'niveau' => 'required',
        ]);

        $classe = classes::create([
            'nom' => $request->nom,
            'niveau' => $request->niveau
        ]);

        // 🔥 Lier l’enseignant à la classe
        if ($request->enseignant_id) {
            $classe->enseignants()->attach($request->enseignant_id);
        }

        return redirect()->route('classes.index')
            ->with('success', 'Classe créée avec succès');
    }



    public function destroy(classes $class)
    {
        $class->delete();
        return back();
    }
    public function affecter(Request $request)
    {
        $classe = classes::find($request->classe_id);

        // $classe->enseignants()->attach($request->enseignant_id);
        $classe->enseignants()->syncWithoutDetaching([$request->enseignant_id]);

        return back()->with('success', 'Enseignant affecté');
    }
    public function edit($id)
    {
        $classe = classes::with('enseignants')->findOrFail($id);
        $enseignants = User::where('role', 'enseignant')->get();

        return view('admin.classes.edit', compact('classe', 'enseignants'));
    }
    public function update(Request $request, $id)
    {
        $classe = classes::findOrFail($id);

        $request->validate([
            'nom' => 'required',
            'niveau' => 'required',
        ]);

        $classe->update([
            'nom' => $request->nom,
            'niveau' => $request->niveau,
        ]);


        if ($request->enseignant_id) {
            $classe->enseignants()->sync([$request->enseignant_id]);
        } else {
            $classe->enseignants()->detach();
        }

        return redirect()->route('classes.index')
            ->with('success', 'Classe modifiée avec succès');
    }



}
