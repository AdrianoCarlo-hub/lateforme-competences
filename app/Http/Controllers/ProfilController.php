<?php

namespace App\Http\Controllers;

use App\Models\Competence;
use App\Http\Requests\ProfilRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $competences = Competence::all();
        $userCompetences = $user->competences()->pluck('competence_id')->toArray();
        return view('profil.edit', compact('user', 'competences', 'userCompetences'));
    }

    public function update(ProfilRequest $request)
    {
        $user = auth()->user();

        if ($request->hasFile('photo_profil')) {
            if ($user->photo_profil) {
                Storage::disk('public')->delete($user->photo_profil);
            }
            $path = $request->file('photo_profil')->store('photos', 'public');
            $user->photo_profil = $path;
        }

        $user->update($request->validated());
        return redirect()->route('profil.edit')->with('success', 'Profil mis à jour.');
    }

    public function ajouterCompetence(Request $request)
    {
        $request->validate([
            'competence_id' => 'required|exists:competences,id',
            'type' => 'required|in:savoir,besoin',
        ]);

        $user = auth()->user();
        if ($user->competences()->where('competence_id', $request->competence_id)->exists()) {
            return back()->with('error', 'Cette compétence est déjà dans votre profil.');
        }

        $user->competences()->attach($request->competence_id, ['type' => $request->type]);
        return back()->with('success', 'Compétence ajoutée.');
    }

    public function supprimerCompetence($id)
    {
        auth()->user()->competences()->detach($id);
        return back()->with('success', 'Compétence retirée.');
    }
}
