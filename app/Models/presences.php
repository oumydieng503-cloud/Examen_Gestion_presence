<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class presences extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'etudiant_id',
        'matiere_id',
        'enseignant_id',
        'classe_id',
        'date',
        'statut',
        

    ];

    // Un patient appartient à un médecin
    public function classes()
    {
        return $this->belongsTo(classes::class, 'classe_id');
    }
    public function matiere()
    {
        return $this->belongsTo(matieres::class, 'matiere_id');
    }
    public function users()
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }
    public function etudiant()
    {
        return $this->belongsTo(\App\Models\etudiants::class, 'etudiant_id');
    }
    public function enseignant()
{
    return $this->belongsTo(\App\Models\User::class, 'enseignant_id');
}

}
