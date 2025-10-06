<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class UserController extends Controller
{
    // Liste tous les utilisateurs
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 10);
        $users = User::with('roles', 'permissions')->paginate($perPage);
        return response()->json($users);
    }


    public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
        'role' => 'nullable|string|exists:roles,name',
        'permissions' => 'nullable|array',
        'permissions.*' => 'string|exists:permissions,name',
    ]);

    $newUser = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
    ]);

    if (isset($data['role'])) {
        $newUser->assignRole($data['role']);
    }

    if (isset($data['permissions'])) {
        $newUser->givePermissionTo($data['permissions']);
    }

    return response()->json([
        'message' => 'Utilisateur créé avec succès',
        'user' => $newUser->load('roles', 'permissions')
    ], 201);
}



    // Affiche un utilisateur spécifique
    public function show($id)
    {
        $user = User::with('roles', 'permissions')->findOrFail($id);
        return response()->json($user);
    }

    // Mise à jour d'un utilisateur
    public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $data = $request->validate([
        'name' => 'sometimes|required|string|max:255',
        'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
        'password' => 'sometimes|nullable|string|min:6',
        'role' => 'sometimes|nullable|string|exists:roles,name',
        'permissions' => 'sometimes|array',
        'permissions.*' => 'string|exists:permissions,name',
    ]);

    if (isset($data['password'])) {
        $data['password'] = bcrypt($data['password']);
    }

    $user->update($data);

    //  Synchroniser le rôle
    if (isset($data['role'])) {
        $user->syncRoles([$data['role']]);
    }

    //  Synchroniser les permissions
    if (isset($data['permissions'])) {
        $user->syncPermissions($data['permissions']);
    }

    return response()->json([
        'message' => 'Utilisateur mis à jour',
        'user' => $user->load('roles', 'permissions')
    ]);
}


    // Supprimer un utilisateur
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'Utilisateur supprimé']);
    }

    // Assigner un rôle à un utilisateur
    public function assignRole(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'role' => 'required|string|exists:roles,name',
        ]);

        $user->assignRole($request->role);

        return response()->json(['message' => "Rôle '{$request->role}' assigné à l'utilisateur"]);
    }

    // Assigner une permission à un utilisateur
    public function givePermission(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'permission' => 'required|string|exists:permissions,name',
        ]);

        $user->givePermissionTo($request->permission);

        return response()->json(['message' => "Permission '{$request->permission}' assignée à l'utilisateur"]);
    }
}
