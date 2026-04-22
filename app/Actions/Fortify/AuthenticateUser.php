<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthenticateUser
{
    public function __invoke(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            if (!$user->active) {
                // Throw custom validation exception for inactive user
                throw ValidationException::withMessages([
                    'email' => ['Your account is inactive. Please contact administrator.'],
                ]);
            }
            return $user;
        }
    }
}
