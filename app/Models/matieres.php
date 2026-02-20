<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class matieres extends Model
{
    //

    use HasFactory;

    protected $fillable = [
        'nom',
        'classe_id',



    ];

    // Un patient appartient à un médecin
    public function classes()
    {
        return $this->belongsTo(classes::class, 'classe_id');
    }
    public function enseignants()
    {
        return $this->belongsToMany(
            \App\Models\User::class,
            'matiere_user',
            'matiere_id',
            'user_id'
        );
    }
}
