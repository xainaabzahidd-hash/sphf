<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Handle unauthenticated users (API mode)
     */
    protected function redirectTo($request): ?string
    {
        return null; // No redirect, only JSON response
    }
}
