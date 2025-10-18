<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
    // 🔍 Liste paginée des utilisateurs
    public function index()
    {
        $utilisateurs = Utilisateur::latest()->paginate(10);

        return response()->json([
            "utilisateurs" => $utilisateurs
        ]);
    }

    // ➕ Création d’un nouvel utilisateur
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'firstname' => 'required',
            'email' => 'required',
            'password' => 'required',
            'role_id' => 'required|exists:roles,id',
        ]);

        $utilisateur = Utilisateur::create([
            'name' => $request->name,
            'firstname' => $request->firstname,
            'email' => $request->email,
            'password' => $request -> password,
            'role_id' => $request->role_id,
        ]);

        return response()->json([
            "message" => "Utilisateur créé avec succès",
            "utilisateur" => $utilisateur
        ], 201);
    }
    // 👁️ Afficher un utilisateur spécifique
    public function show($id)
    {
        $utilisateur = Utilisateur::find($id);

        if (!$utilisateur) {
            return response()->json([
                "message" => "Utilisateur non trouvé"
            ], 404);
        }

        return response()->json([
            "utilisateur" => $utilisateur
        ]);
    }

    // ✏️ Mettre à jour un utilisateur
    public function update(Request $request, $id)
    {
        $utilisateur = Utilisateur::find($id);

        if (!$utilisateur) {
            return response()->json([
                "message" => "Utilisateur non trouvé"
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|required',
            'firstname' => 'sometimes|required',
            'email' => 'sometimes|required',
            'password' => 'sometimes|required',
            'role_id' => 'sometimes|required|exists:roles,id',
        ]);

        $utilisateur->name = $request->get('name', $utilisateur->name);
        $utilisateur->firstname = $request->get('firstname', $utilisateur->firstname);
        $utilisateur->email = $request->get('email', $utilisateur->email);
        if ($request->has('password')) {
            $utilisateur->password = Hash::make($request->password);
        }
        $utilisateur->role_id = $request->get('role_id', $utilisateur->role_id);

        $utilisateur->save();

        return response()->json([
            "message" => "Utilisateur mis à jour avec succès",
            "utilisateur" => $utilisateur
        ]);
    }
}
