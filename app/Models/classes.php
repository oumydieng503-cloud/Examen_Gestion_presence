<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class classes extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'nom',
        'niveau',
        'enseignant_id',

    ];

    // Un patient appartient à un médecin
    public function enseignants()
    {
        return $this->belongsToMany(User::class, 'classe_user', 'classe_id', 'user_id')->where('role', 'enseignant');
    }


    public function etudiants()
    {
        return $this->hasMany(\App\Models\etudiants::class, 'classe_id');
    }



}
