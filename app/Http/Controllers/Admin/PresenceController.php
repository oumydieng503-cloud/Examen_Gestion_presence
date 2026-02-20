<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\presences;

class PresenceController extends Controller
{
    public function index()
    {
        $presence = presences::with(['etudiant','matiere','enseignant','etudiant.classe'])->get();

        return view('admin.presences.index', compact('presence'));
    }
}
