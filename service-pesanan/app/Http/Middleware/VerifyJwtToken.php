<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;

class VerifyJwtToken
{
    public function handle(Request $request, Closure $next)
    {
        $authHeader = $request->header('Authorization');

        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            return response()->json(['message' => 'Token JWT tidak ditemukan'], 401);
        }

        $token = substr($authHeader, 7);

        try {
            $decoded = JWT::decode($token, new Key(env('JWT_SECRET'), 'HS256'));
            $request->attributes->set('jwt_user', (array) $decoded);
        } catch (ExpiredException $e) {
            return response()->json(['message' => 'Token JWT sudah kedaluwarsa'], 401);
        } catch (Exception $e) {
            return response()->json(['message' => 'Signature atau format token JWT tidak valid'], 401);
        }

        return $next($request);
    }
}