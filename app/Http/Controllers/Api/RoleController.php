<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    // Liste tous les rôles
    public function index()
    {
        return response()->json(Role::all());
    }

    // Crée un nouveau rôle
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name',
        ]);

        $role = Role::create(['name' => $request->name]);

        return response()->json($role, 201);
    }

    // Affiche un rôle précis
    public function show($id)
    {
        $role = Role::findOrFail($id);
        return response()->json($role);
    }

    // Met à jour un rôle
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|string|unique:roles,name,'.$role->id,
        ]);

        $role->update(['name' => $request->name]);

        return response()->json($role);
    }

    // Supprime un rôle
    public function destroy($id)
    {
        Role::findOrFail($id)->delete();

        return response()->json(null, 204);
    }
}
