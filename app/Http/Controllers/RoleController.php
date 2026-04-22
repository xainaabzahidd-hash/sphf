<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{

    public function getRolePermissions($id)
    {
        $role = Role::findOrFail($id);
        $permissions = $role->permissions->pluck('name');

        return response()->json([
            'permissions' => $permissions
        ]);
    }


    // public function assignPermission(Request $request)
    // {
    //     $role = Role::find($request->role_id);
    //     $role->syncPermissions($request->permissions);

    //     return back()->with('success', 'Permissions updated');
    // }


    public function assignPermission(Request $request)
    {
        $role = Role::findOrFail($request->role_id);

        // Only assign permissions allowed for platform
        if ($request->platform && $role->name !== 'admin') {
            $permissions = Permission::whereIn('name', $request->permissions)
                ->where('platform', $request->platform)
                ->pluck('name')
                ->toArray();
            $role->syncPermissions($permissions);
        } else {
            // Admin gets all assigned permissions
            $role->syncPermissions($request->permissions);
        }

        return back()->with('success', 'Permissions updated');
    }


    public function index()
    {
        $screenPermissions = Permission::where('type', 'screen')
            ->where('platform', 'web')
            ->get();

        $formPermissionsWeb = Permission::where('type', 'form')
            ->where('platform', 'web')
            ->get();

        $formPermissionsApp = Permission::where('type', 'form')
            ->where('platform', 'app')
            ->get();

        $roles = Role::where('id', '!=', 1)->get();

        return view('admin-forms.role', compact(
            'roles',
            'screenPermissions',
            'formPermissionsWeb',
            'formPermissionsApp'
        ));
    }



    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $role = Role::create(['name' => $request->name, 'platform_type' => $request->platform_type]);

        return response()->json([
            'message' => 'Role created successfully',
            'role' => $role // ensures created_at is present
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $role = Role::findOrFail($id);
        $role->update(['name' => $request->name, 'platform_type' => $request->platform_type]);

        return response()->json([
            'message' => 'Role updated successfully',
            'role' => $role
        ]);
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return response()->json(['message' => 'Role deleted successfully']);
    }

    public function edit($id)
    {
        // dd($id);
        $role = Role::findOrFail($id);
        return response()->json($role);
    }
}
