<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PembayaranController extends Controller
{
    // 1. GET /api/pembayaran
    public function index()
    {
        return response()->json(['data' => Pembayaran::all()], 200);
    }

    // 2. POST /api/pembayaran (Komunikasi ke Service Pesanan)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pesanan_id' => 'required|integer',
            'metode'     => 'required|string|max:50',
        ]);

        // Validasi pesanan ke Service Pesanan (meneruskan header Authorization)
        $pesananRes = Http::withHeaders([
            'Authorization' => $request->header('Authorization'),
            'X-Trace-Id'    => $request->header('X-Trace-Id', uniqid('trace-')),
        ])->get(env('PESANAN_SERVICE_URL') . '/pesanan/' . $validated['pesanan_id']);

        if ($pesananRes->status() === 404) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        $pesanan = $pesananRes->json('data');

        $pembayaran = Pembayaran::create([
            'pesanan_id' => $validated['pesanan_id'],
            'metode'     => $validated['metode'],
            'nominal'    => $pesanan['total_harga'],
            'status'     => 'BERHASIL',
        ]);

        return response()->json(['message' => 'Pembayaran berhasil diproses', 'data' => $pembayaran], 201);
    }

    // 3. GET /api/pembayaran/{id}
    public function show($id)
    {
        $pembayaran = Pembayaran::find($id);
        if (!$pembayaran) {
            return response()->json(['message' => 'Data pembayaran tidak ditemukan'], 404);
        }
        return response()->json(['data' => $pembayaran], 200);
    }

    // 4. PUT /api/pembayaran/{id}/status
    public function updateStatus(Request $request, $id)
    {
        $pembayaran = Pembayaran::find($id);
        if (!$pembayaran) {
            return response()->json(['message' => 'Data pembayaran tidak ditemukan'], 404);
        }

        $validated = $request->validate(['status' => 'required|string']);
        $pembayaran->update(['status' => $validated['status']]);

        return response()->json(['message' => 'Status pembayaran diperbarui', 'data' => $pembayaran], 200);
    }

    // 5. DELETE /api/pembayaran/{id}
    public function destroy($id)
    {
        $pembayaran = Pembayaran::find($id);
        if (!$pembayaran) {
            return response()->json(['message' => 'Data pembayaran tidak ditemukan'], 404);
        }

        $pembayaran->delete();
        return response()->json(['message' => 'Data pembayaran dihapus'], 200);
    }
}