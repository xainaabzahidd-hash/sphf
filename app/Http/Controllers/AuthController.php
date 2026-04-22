<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $input = $request->all();
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required'
        ]);

        $user = User::create([
            'name'     => $input['name'],
            'email'    => $input['email'],
            'password' => Hash::make($input['password']),
        ]);

        return response()->json([
            'message'  => 'user registered successfully',
            'token' => $user->createToken('api')->plainTextToken
        ]);
    }

    public function login(Request $request)
    {
        $input = $request->all();
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $input['email'])->first();

        if (! $user || ! Hash::check($input['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        $rememberMe = $input['remember_me'] ?? 0;
        $deviceId = $input['device_id'] ?? null;

        if ($rememberMe) {
            $user->remember_me = $rememberMe;
            $user->remember_token = Str::random(60);
            $user->save();
        }
        if ($deviceId) {
            $user->device_id = $deviceId;
            $user->save();
        }

        $permissions = $user->getAllPermissions()->pluck('name');
        $roleName = $user->getRoleNames()->first();

        $userData = [
            'id'                  => $user->id,
            'zone_id'             => $user->zone_id,
            'role_id'             => $user->role_id,
            'role_name'           => $roleName,
            'district_id'         => $user->district_id,
            'name'                => $user->name,
            'email'               => $user->email,
            'email_verified_at'   => $user->email_verified_at,
            'two_factor_secret'   => $user->two_factor_secret,
            'two_factor_recovery_codes' => $user->two_factor_recovery_codes,
            'two_factor_confirmed_at'   => $user->two_factor_confirmed_at,
            'created_at'          => $user->created_at,
            'updated_at'          => $user->updated_at,
            'permissions'         => $permissions,
            'remember_me'         => $user->remember_me,
            'remember_token'      => $user->remember_token,
            'device_id'           => $user->device_id,
            'platform_type'       =>$user->platform_type,
        ];


        return response()->json([
            'user'  => $userData,
            'token' => $user->createToken('api')->plainTextToken,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
