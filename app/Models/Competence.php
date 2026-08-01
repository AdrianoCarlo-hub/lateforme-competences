<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competence extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'description',
    ];

    /**
     * Relation : Utilisateurs qui ont cette compétence (savoir ou besoin)
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_competences')
                    ->withPivot('type')
                    ->withTimestamps();
    }

    /**
     * Relation : Utilisateurs qui ont cette compétence comme savoir
     */
    public function usersSavoir()
    {
        return $this->belongsToMany(User::class, 'user_competences')
                    ->wherePivot('type', 'savoir')
                    ->withTimestamps();
    }

    /**
     * Relation : Utilisateurs qui ont cette compétence comme besoin
     */
    public function usersBesoin()
    {
        return $this->belongsToMany(User::class, 'user_competences')
                    ->wherePivot('type', 'besoin')
                    ->withTimestamps();
    }
}