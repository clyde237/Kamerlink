<?php

namespace App\Http\Controllers\Entreprise;

use App\Http\Controllers\Controller;
use App\Models\Rappel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RappelController extends Controller
{
    // Lister les rappels
    public function index()
    {
        $entreprise = Auth::user()->entreprise;

        $rappels = Rappel::where('entreprise_id', $entreprise->id)
            ->orderBy('completee')
            ->orderBy('date_rappel')
            ->orderByDesc('created_at')
            ->get();

        return response()->json(['rappels' => $rappels]);
    }

    // Créer un rappel
    public function store(Request $request)
    {
        $request->validate([
            'titre'       => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'date_rappel' => 'nullable|date|after_or_equal:today',
        ]);

        $entreprise = Auth::user()->entreprise;

        $rappel = Rappel::create([
            'entreprise_id' => $entreprise->id,
            'titre'         => $request->titre,
            'description'   => $request->description,
            'date_rappel'   => $request->date_rappel,
            'completee'     => false,
        ]);

        return response()->json([
            'success' => true,
            'rappel'  => $rappel,
        ]);
    }

    // Marquer comme complété / non complété
    public function toggle($id)
    {
        $entreprise = Auth::user()->entreprise;

        $rappel = Rappel::where('id', $id)
            ->where('entreprise_id', $entreprise->id)
            ->firstOrFail();

        $rappel->update(['completee' => !$rappel->completee]);

        return response()->json([
            'success'   => true,
            'completee' => $rappel->completee,
        ]);
    }

    // Supprimer un rappel
    public function destroy($id)
    {
        $entreprise = Auth::user()->entreprise;

        Rappel::where('id', $id)
            ->where('entreprise_id', $entreprise->id)
            ->firstOrFail()
            ->delete();

        return response()->json(['success' => true]);
    }
}
