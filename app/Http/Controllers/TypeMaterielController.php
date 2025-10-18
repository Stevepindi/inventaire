<?php

namespace App\Http\Controllers;
use App\Models\TypeMateriel;
use Illuminate\Http\Request;

class TypeMaterielController extends Controller
{
    public function index()
    {
        $typeMateriel = TypeMateriel::latest()->paginate(10);
        $typeMaterielsAll = TypeMateriel::all();

        return response()->json([
            "typeMateriel" => $typeMateriel,
            "typeMaterielsAll" => $typeMaterielsAll
        ]);
    }   
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles',
        ]);

        $typeMateriel = TypeMateriel::create([
            'name' => $request->name,
        ]);

        return response()->json([
            "message" => "Role created successfully",
            "typeMateriel" => $typeMateriel
        ], 201);
    }  
    public function show($id)
    {
        $typeMateriel = TypeMateriel::find($id);
    
        if (!$typeMateriel) {
            return response()->json(['message' => 'Type de matériel non trouvé'], 404);
        }
    
        return response()->json($typeMateriel);
    }   
    public function update(Request $request, $id)
    {
        $typeMateriel = TypeMateriel::find($id);
    
        if (!$typeMateriel) {
            return response()->json(['message' => 'Type de matériel non trouvé'], 404);
        }
    
        $request->validate([
            'name' => 'required|string|max:255|unique:type_materiels,name,' . $typeMateriel->id,
        ]); 
        $typeMateriel->update([
            'name' => $request->name,
        ]);     
        return response()->json([
            "message" => "TypeMateriel updated successfully",
            "typeMateriel" => $typeMateriel
        ]);
    }
}
