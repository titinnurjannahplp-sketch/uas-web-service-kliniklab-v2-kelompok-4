<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KlinikLabTokenMiddleware
{
    private const VALID_TOKEN = 'kliniklab-secret-token-2026';

    public function handle(Request $request, Closure $next): Response
    {
        $authHeader = (string) $request->header('Authorization', '');

        if (!preg_match('/^Bearer\s+(\S+)$/', $authHeader, $matches) || !hash_equals(self::VALID_TOKEN, $matches[1])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: Bearer Token tidak valid atau tidak ditemukan.',
            ], 401);
        }

        return $next($request);
    }
}
