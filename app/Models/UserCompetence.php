<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCompetence extends Model
{
    use HasFactory;

    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'user_competences';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'competence_id',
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
     * Relation : Utilisateur associé
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : Compétence associée
     */
    public function competence()
    {
        return $this->belongsTo(Competence::class);
    }
}