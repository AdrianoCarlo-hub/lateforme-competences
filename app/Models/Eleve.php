<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Eleve extends Model
{
    use HasFactory;

    protected $table = 'eleves';

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'sexe',
        'adresse',
        'telephone',
        'classe_id'
    ];

    // Méthode de recherche
    public function scopeSearch($query, $keyword)
    {
        return $query->where('nom', 'like', "%{$keyword}%")
                     ->orWhere('prenom', 'like', "%{$keyword}%")
                     ->orWhere('telephone', 'like', "%{$keyword}%");
    }
}