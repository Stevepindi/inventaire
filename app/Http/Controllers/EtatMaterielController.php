<?php

namespace App\Http\Controllers;
use App\Models\EtatMateriel;
use Illuminate\Http\Request;

class EtatMaterielController extends Controller
{
    public function index()
    {
        $EtatMateriel = EtatMateriel::latest()->paginate(10);
        $EtatMaterielsAll = EtatMateriel::all();

        return response()->json([
            "EtatMateriel" => $EtatMateriel,
            "EtatMaterielsAll" => $EtatMaterielsAll
        ]); 
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles',
        ]);

        $etatMateriel = EtatMateriel::create([
            'name' => $request->name,
        ]);

        return response()->json([
            "message" => "Role created successfully",
            "etatMateriel" => $etatMateriel
        ], 201);
    }
    public function show($id)
    {
        $etatMateriel = EtatMateriel::find($id);
    
        if (!$etatMateriel) {
            return response()->json(['message' => 'Type de matériel non trouvé'], 404);
        }
        return response()->json($etatMateriel);
    }  
    public function update(Request $request, $id)
    {
        $etatMateriel = EtatMateriel::find($id);
    
        if (!$etatMateriel) {
            return response()->json(['message' => 'Type de matériel non trouvé'], 404);
        }
    
        $request->validate([
            'name' => 'required|string|max:255|unique:etat_materiels,name,' . $etatMateriel->id,
        ]);
        $etatMateriel->update([
            'name' => $request->name,
        ]);
        return response()->json([
            "message" => "EtatMateriel updated successfully",
            "etatMateriel" => $etatMateriel
        ]);
    }
}
