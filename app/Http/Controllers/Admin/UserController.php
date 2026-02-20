<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\users;
use Illuminate\Http\Request;
use App\Models\classes;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $classes = classes::all();
        return view('admin.users.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        // Si c'est un étudiant → l'ajouter dans table etudiants
        if ($request->role === 'etudiant' && $request->classe_id) {

            $matricule = 'MAT-' . strtoupper(uniqid());

            \App\Models\etudiants::create([
                'user_id' => $user->id,
                'classe_id' => $request->classe_id,
                'matricule' => $matricule,
            ]);
        }

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur créé avec succès');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back();
    }
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'role' => 'required'
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? bcrypt($request->password) : $user->password,
            'role' => $request->role,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur mis à jour avec succès');
    }
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

}
