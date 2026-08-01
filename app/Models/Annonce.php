<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Annonce extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'titre',
        'contenu',
        'type',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'type' => 'string',
    ];

    /**
     * Relation : Utilisateur auteur de l'annonce
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : Commentaires de l'annonce
     */
    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

    /**
     * Scope pour les offres
     */
    public function scopeOffres($query)
    {
        return $query->where('type', 'offre');
    }

    /**
     * Scope pour les demandes
     */
    public function scopeDemandes($query)
    {
        return $query->where('type', 'demande');
    }

    /**
     * Accesseur : libellé du type en français
     */
    public function getTypeLabelAttribute()
    {
        return $this->type === 'offre' ? 'Offre' : 'Demande';
    }

    /**
     * Accesseur : badge CSS pour le type
     */
    public function getTypeBadgeClassAttribute()
    {
        return $this->type === 'offre' ? 'bg-success' : 'bg-primary';
    }
}
