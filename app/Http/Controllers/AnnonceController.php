<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Http\Requests\AnnonceRequest;

class AnnonceController extends Controller
{
    public function index()
    {
        $annonces = auth()->user()->annonces()->latest()->paginate(10);
        return view('annonces.index', compact('annonces'));
    }

    public function create()
    {
        return view('annonces.create');
    }

    public function store(AnnonceRequest $request)
    {
        $annonce = auth()->user()->annonces()->create($request->validated());
        return redirect()->route('annonces.show', $annonce)->with('success', 'Annonce créée.');
    }

    public function show(Annonce $annonce)
    {
        $annonce->load('user', 'commentaires.user');
        return view('annonces.show', compact('annonce'));
    }

    public function edit(Annonce $annonce)
    {
        $this->authorize('update', $annonce);
        return view('annonces.edit', compact('annonce'));
    }

    public function update(AnnonceRequest $request, Annonce $annonce)
    {
        $this->authorize('update', $annonce);
        $annonce->update($request->validated());
        return redirect()->route('annonces.show', $annonce)->with('success', 'Annonce mise à jour.');
    }

    public function destroy(Annonce $annonce)
    {
        $this->authorize('delete', $annonce);
        $annonce->delete();
        return redirect()->route('annonces.index')->with('success', 'Annonce supprimée.');
    }
}
