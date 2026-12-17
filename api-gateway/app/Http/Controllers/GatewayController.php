<?php

namespace App\Http\Controllers;

use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GatewayController extends Controller
{
    public function forward(Request $request, string $service, string $path = '')
    {
        $baseUrls = [
            'produk'     => env('KATALOG_SERVICE_URL') . '/produk',
            'pesanan'    => env('PESANAN_SERVICE_URL') . '/pesanan',
            'pembayaran' => env('PEMBAYARAN_SERVICE_URL') . '/pembayaran',
        ];

        if (!isset($baseUrls[$service])) {
            return response()->json(['message' => 'Service tidak dikenali oleh Gateway'], 404);
        }

        $targetUrl = $baseUrls[$service] . ($path !== '' ? '/' . $path : '');
        $traceId   = $request->header('X-Trace-Id') ?: 'trace-' . Str::random(12);

        $headers = [
            'Accept'     => 'application/json',
            'X-Trace-Id' => $traceId,
        ];

        if ($request->hasHeader('Authorization')) {
            $headers['Authorization'] = $request->header('Authorization');
        }

        $response = Http::withHeaders($headers)->send($request->method(), $targetUrl, [
            'query' => $request->query(),
            'json'  => $request->all(),
        ]);

        return response($response->body(), $response->status())
            ->header('Content-Type', 'application/json')
            ->header('X-Trace-Id', $traceId);
    }

    // Endpoint bantu untuk membuat token JWT Valid & Expired (untuk Skenario Test #4, #6, #7)
    public function generateTestTokens()
    {
        $secret = env('JWT_SECRET');

        $validToken = JWT::encode([
            'sub'  => 'mahasiswa_unuja_01',
            'role' => 'customer',
            'iat'  => time(),
            'exp'  => time() + 3600, // Berlaku 1 jam
        ], $secret, 'HS256');

        $expiredToken = JWT::encode([
            'sub'  => 'mahasiswa_unuja_01',
            'role' => 'customer',
            'iat'  => time() - 7200,
            'exp'  => time() - 3600, // Kedaluwarsa 1 jam lalu
        ], $secret, 'HS256');

        return response()->json([
            'valid_token'   => $validToken,
            'expired_token' => $expiredToken,
        ]);
    }
}