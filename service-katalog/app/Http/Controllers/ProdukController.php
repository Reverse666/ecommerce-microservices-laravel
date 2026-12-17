<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // 1. GET /api/produk
    public function index()
    {
        return response()->json(['data' => Produk::all()], 200);
    }

    // 2. POST /api/produk
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'  => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'stok'  => 'required|integer|min:0',
        ]);

        $produk = Produk::create($validated);
        return response()->json(['message' => 'Produk berhasil ditambahkan', 'data' => $produk], 201);
    }

    // 3. GET /api/produk/{id}
    public function show($id)
    {
        $produk = Produk::find($id);
        if (!$produk) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }
        return response()->json(['data' => $produk], 200);
    }

    // 4. PUT /api/produk/{id}
    public function update(Request $request, $id)
    {
        $produk = Produk::find($id);
        if (!$produk) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        $produk->update($request->only(['nama', 'harga', 'stok']));
        return response()->json(['message' => 'Produk diperbarui', 'data' => $produk], 200);
    }

    // 5. DELETE /api/produk/{id}
    public function destroy($id)
    {
        $produk = Produk::find($id);
        if (!$produk) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        $produk->delete();
        return response()->json(['message' => 'Produk dihapus'], 200);
    }
}