<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'annonce_id',
        'user_id',
        'contenu',
    ];

    /**
     * Relation : Annonce associée
     */
    public function annonce()
    {
        return $this->belongsTo(Annonce::class);
    }

    /**
     * Relation : Utilisateur auteur du commentaire
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}