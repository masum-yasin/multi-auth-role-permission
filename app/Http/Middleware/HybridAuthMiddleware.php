<?php

namespace App\Http\Middleware;

use App\Helper\JWTToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class HybridAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // 1) If already logged in via session (superadmin / vendor / permission user)
        if (Auth::guard('web')->check()) {
            return $next($request);
        }

        // 2) Optional: vendor admin JWT fallback (is_admin = 2)
        $token  = $request->cookie('token');
        $decode = JWTToken::VerifyToken($token);

        if ($decode !== "Unauthorized") {
            $user = User::find($decode->userID ?? null);

            if ($user && (int)$user->is_admin === 2) {
                Auth::guard('web')->login($user);
                return $next($request);
            }
        }

        // 3) Not authenticated
        return redirect()->route('login.page');
    }
}
