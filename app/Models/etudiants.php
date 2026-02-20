<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class etudiants extends Model
{
    //
    
      use HasFactory;

    protected $fillable = [
        'user_id',
        'classe_id',
        'matricule',
        
    ];

    // Un patient appartient à un médecin
  public function classe()
{
    return $this->belongsTo(\App\Models\classes::class, 'classe_id');
}


public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}

}
