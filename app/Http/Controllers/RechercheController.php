<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class RechercheController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query();

        if ($request->filled('competence')) {
            $competence = mb_strtolower($request->competence, 'UTF-8');
            $users->whereHas('competences', function ($q) use ($competence) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$competence}%"]);
            });
        }

        if ($request->filled('ville')) {
            $ville = mb_strtolower($request->ville, 'UTF-8');
            $users->whereRaw('LOWER(ville) LIKE ?', ["%{$ville}%"]);
        }

        if ($request->filled('type')) {
            $type = $request->type;
            $users->whereHas('competences', function ($q) use ($type) {
                $q->where('type', $type);
            });
        }

        $users = $users->paginate(10);

        return view('recherche.index', compact('users'));
    }
}
