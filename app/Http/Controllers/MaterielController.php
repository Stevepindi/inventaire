<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materiel;

class MaterielController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'marque' => 'nullable|string|max:255',
            'modele' => 'nullable|string|max:255',
            'sn' => 'nullable|string|max:255',
            'adresseMac' => 'nullable|string|max:255',
            'adresseIp' => 'nullable|string|max:255',
            'ram' => 'nullable|string|max:255',
            'disqueDur' => 'nullable|string|max:255',
            'dureeAmortissement' => 'nullable|integer',
            'utiliserpar' => 'nullable|string|max:255',
            'commentaire' => 'nullable|string',
            'statut' => 'nullable|string|max:255',
            'dateUtilisation' => 'nullable|date',
            'dateFinUtilisation' => 'nullable|date',
            'type_materiel_id' => 'required|exists:type_materiels,id',
            'etat_materiel_id' => 'required|exists:etat_materiels,id',
            'site_id' => 'required|exists:sites,id',
        ]);

        $materiel = new \App\Models\Materiel($validated);
        $materiel->save();

        return response()->json($materiel, 201);
    }

    public function show($id)
    {
        $materiel = \App\Models\Materiel::findOrFail($id);
        return response()->json($materiel);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'marque' => 'nullable|string|max:255',
            'modele' => 'nullable|string|max:255',
            'sn' => 'nullable|string|max:255',
            'adresseMac' => 'nullable|string|max:255',
            'adresseIp' => 'nullable|string|max:255',
            'ram' => 'nullable|string|max:255',
            'disqueDur' => 'nullable|string|max:255',
            'dureeAmortissement' => 'nullable|integer',
            'utiliserpar' => 'nullable|string|max:255',
            'commentaire' => 'nullable|string',
            'statut' => 'nullable|string|max:255',
            'dateUtilisation' => 'nullable|date',
            'dateFinUtilisation' => 'nullable|date',
            'type_materiel_id' => 'required|exists:type_materiels,id',
            'etat_materiel_id' => 'required|exists:etat_materiels,id',
            'site_id' => 'required|exists:sites,id',
        ]);
        $materiel = \App\Models\Materiel::findOrFail($id);
        $materiel->update($validated);

        return response()->json($materiel);
    }
    public function delete($id)
    {
        $materiel = \App\Models\Materiel::findOrFail($id);
        $materiel->delete();

        return response()->json(null, 204);
    }
    public function index()
    {
        $materiels = \App\Models\Materiel::all();
        return response()->json($materiels);
    }
    
}
