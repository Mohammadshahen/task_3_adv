<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next): JsonResponse
    {
        $header = $request->bearerToken();

        if (empty($header) || ! is_string($header)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = User::where('api_token', $header)->first();

        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
