<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PesananController extends Controller
{
    // 1. GET /api/pesanan
    public function index()
    {
        return response()->json(['data' => Pesanan::all()], 200);
    }

    // 2. POST /api/pesanan (Komunikasi ke Service Katalog Produk)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|integer',
            'jumlah'    => 'required|integer|min:1',
        ]);

        // Cek produk ke Service Katalog Produk
        $katalogRes = Http::withHeaders([
            'X-Trace-Id' => $request->header('X-Trace-Id', uniqid('trace-')),
        ])->get(env('KATALOG_SERVICE_URL') . '/produk/' . $validated['produk_id']);

        if ($katalogRes->status() === 404) {
            return response()->json(['message' => 'Produk tidak ditemukan di katalog'], 404);
        }

        $produk = $katalogRes->json('data');
        if ($produk['stok'] < $validated['jumlah']) {
            return response()->json(['message' => 'Stok produk tidak mencukupi'], 422);
        }

        $pesanan = Pesanan::create([
            'produk_id'   => $validated['produk_id'],
            'jumlah'      => $validated['jumlah'],
            'total_harga' => $produk['harga'] * $validated['jumlah'],
            'status'      => 'MENUNGGU_PEMBAYARAN',
        ]);

        return response()->json(['message' => 'Pesanan berhasil dibuat', 'data' => $pesanan], 201);
    }

    // 3. GET /api/pesanan/{id}
    public function show($id)
    {
        $pesanan = Pesanan::find($id);
        if (!$pesanan) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }
        return response()->json(['data' => $pesanan], 200);
    }

    // 4. PUT /api/pesanan/{id}/status
    public function updateStatus(Request $request, $id)
    {
        $pesanan = Pesanan::find($id);
        if (!$pesanan) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        $validated = $request->validate(['status' => 'required|string']);
        $pesanan->update(['status' => $validated['status']]);

        return response()->json(['message' => 'Status pesanan diperbarui', 'data' => $pesanan], 200);
    }

    // 5. DELETE /api/pesanan/{id}
    public function destroy($id)
    {
        $pesanan = Pesanan::find($id);
        if (!$pesanan) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        $pesanan->delete();
        return response()->json(['message' => 'Pesanan dibatalkan'], 200);
    }
}