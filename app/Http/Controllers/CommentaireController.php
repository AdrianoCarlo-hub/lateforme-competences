<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Commentaire;
use Illuminate\Http\Request;

class CommentaireController extends Controller
{
    public function store(Request $request, Annonce $annonce)
    {
        $request->validate(['contenu' => 'required|string|max:500']);
        $annonce->commentaires()->create([
            'user_id' => auth()->id(),
            'contenu' => $request->contenu,
        ]);
        return redirect()->route('annonces.show', $annonce)->with('success', 'Commentaire ajouté.');
    }

    public function destroy(Commentaire $commentaire)
    {
        if ($commentaire->user_id !== auth()->id()) {
            abort(403, 'Non autorisé.');
        }
        $annonceId = $commentaire->annonce_id;
        $commentaire->delete();
        return redirect()->route('annonces.show', $annonceId)->with('success', 'Commentaire supprimé.');
    }
}
