<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    // public function classes()
    //{
    //  return $this->hasMany(classes::class, 'enseignant_id');
    // }
    public function classes()
    {
        return $this->belongsToMany(
            \App\Models\classes::class,
            'classe_user',
            'user_id',
            'classe_id'
        );
    }

    public function etudiant()
    {
        return $this->hasOne(\App\Models\etudiants::class);
    }
    public function matieres()
    {
        return $this->belongsToMany(
            \App\Models\matieres::class,
            'matiere_user',
            'user_id',
            'matiere_id'
        );
    }


}
