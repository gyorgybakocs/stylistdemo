<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateGuest
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('web')->check()) {
            return $next($request);
        }

        Auth::login(User::make([
            'id' => (int) str_replace('.', '', microtime(true)),
            'uid' => (string) Str::ulid(),
        ]));

        return $next($request);
    }
}
