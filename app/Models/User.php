<?php

namespace App\Models;

use App\Models\Annonce;
use App\Models\Commentaire;
use App\Models\Competence;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'prenom',
        'email',
        'password',
        'photo_profil',
        'biographie',
        'ville',
    ];

    /**
     * Les attributs qui doivent être cachés pour les tableaux.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les attributs qui doivent être castés.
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

    /**
     * Relation : Compétences de l'utilisateur (avec type savoir/besoin)
     */
    public function competences()
    {
        return $this->belongsToMany(Competence::class, 'user_competences')
                    ->withPivot('type')
                    ->withTimestamps();
    }

    /**
     * Relation : Compétences que l'utilisateur possède (savoir)
     */
    public function savoirs()
    {
        return $this->belongsToMany(Competence::class, 'user_competences')
                    ->wherePivot('type', 'savoir')
                    ->withTimestamps();
    }

    /**
     * Relation : Compétences que l'utilisateur souhaite apprendre (besoin)
     */
    public function besoins()
    {
        return $this->belongsToMany(Competence::class, 'user_competences')
                    ->wherePivot('type', 'besoin')
                    ->withTimestamps();
    }

    /**
     * Relation : Annonces publiées par l'utilisateur
     */
    public function annonces()
    {
        return $this->hasMany(Annonce::class);
    }

    /**
     * Relation : Commentaires écrits par l'utilisateur
     */
    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

    /**
     * Accesseur pour obtenir le nom complet
     */
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->name;
    }

    /**
     * Accesseur pour obtenir l'URL de la photo de profil
     */
    public function getPhotoUrlAttribute()
    {
        if ($this->photo_profil) {
            return asset('storage/' . $this->photo_profil);
        }
        return asset('images/default-avatar.png'); // à créer
    }
}