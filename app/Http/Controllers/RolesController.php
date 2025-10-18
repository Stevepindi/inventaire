<?php

namespace App\Http\Controllers;
use App\Models\Role;
use Illuminate\Http\Request;

class RolesController extends Controller
{
        public function index()
    {
        $role = Role::latest()->paginate(10);
        $rolesAll = Role::all();

        return response()->json([
            "role" => $role,
            "rolesAll" => $rolesAll
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles',
        ]);

        $role = Role::create([
            'name' => $request->name,
        ]);

        return response()->json([
            "message" => "Role created successfully",
            "role" => $role
        ], 201);
    }
    public function show($id)
    {
        $role = Role::find($id);
        if (!$role) {
            return response()->json([
                "message" => "Role not found"
            ], 404);
        }
        return response()->json([
            "role" => $role
        ]);
    }
    public function update(Request $request, Role $classe)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $classe->id,
        ]); 
        $classe->update([
            'name' => $request->name,
        ]);     
        return response()->json([
            "message" => "Role updated successfully",
            "role" => $classe
        ]);
    }

}
