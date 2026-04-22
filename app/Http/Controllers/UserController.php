<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\Tehsil;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->get();
        // dd($users);
        $roles = Role::all();
        // dd($roles);
        $divisions = Division::all();
        return view('admin-forms.user', compact('users', 'roles', 'divisions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role_id' => 'required',
            'division_id' => 'nullable',
            'districts' => 'nullable|array', // new
            'zone_id' => 'nullable',
            'active' => 'required',
            'platform_type' => 'required'
        ]);
        // dd($request);
        $user = User::create([
            'name' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'district_id' => $request->districts, // store array directly
            'division_id' => $request->division_id,
            'zone_id' => $request->zone_id,
            'active' => $request->active,
            'platform_type' => $request->platform_type
        ]);

        $role = Role::find($request->role_id);
        $user->assignRole($role->name);
        $user->load('roles');
        $user->role_name = $user->roles->first()->name ?? null;

        return response()->json([
            'message' => 'User created successfully!',
            'user' => $user
        ]);
    }



    public function edit(User $user)
    {
        $user->load('roles');
        $user->districts = $user->district_id ?? []; // return simple array
        return response()->json($user);
    }


    public function update(Request $request, User $user)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role_id' => 'required|exists:roles,id',
            'districts' => 'nullable|array', // new
            'password' => 'nullable|min:6',
            'division_id' => 'nullable',
            'zone_id'  => 'nullable',
            'active' => 'required',
            'platform_type' => 'required'
        ]);

        $data = [
            'name' => $request->username,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'district_id' => $request->districts, // store array directly
            'division_id' => $request->division_id,
            'zone_id' => $request->zone_id,
            'active' => $request->active,
            'platform_type' => $request->platform_type
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // Update Spatie Role
        $role = Role::find($request->role_id);
        $user->syncRoles([$role->name]);

        // Load roles
        $user->load('roles');
        $user->role_name = $user->roles->first()->name ?? null;

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user
        ]);
    }

    public function EditProfile(Request $request, User $user)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => 'nullable|min:6',
        ]);

        // Detect changes
        $emailChanged = $request->email !== $user->email;
        $passwordChanged = $request->filled('password');

        // Update user data
        $data = [
            'name' => $request->username,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'district_id' => $request->districts,
            'division_id' => $request->division_id,
            'active' => $request->active,
            'zone_id' => $request->zone_id,
            'platform_type' => $request->platform_type
        ];

        if ($passwordChanged) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // Update Spatie Role
        if ($request->filled('role_id')) {
            $role = Role::find($request->role_id);
            $user->syncRoles([$role->name]);
        }

        // Logout from all devices if email or password changed
        if ($emailChanged || $passwordChanged) {
            // if ($passwordChanged) {
            //     Auth::logoutOtherDevices($request->password);
            // }
            DB::table('sessions')->where('user_id', $user->id)->delete();
            Auth::logout();
        }

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }



    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'User deleted successfully!']);
    }


    public function getDistricts($division_id)
    {
        $districts = District::where('division_id', $division_id)->get();

        return response()->json($districts);
    }
    public function getTehsils($district_id)
    {
        $tehsils = Tehsil::where('district_id', $district_id)->get();

        return response()->json($tehsils);
    }

    public function getDivision($zone_id)
    {
        $divisions = Division::where('zone_id', $zone_id)->get();
        return response()->json($divisions);
    }
}
