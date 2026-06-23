<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1. Mengambil semua produk
    public function index()
    {
        $products = Product::all();
        return response()->json($products);
    }

    // 2. Mengambil detail satu produk
    public function show($id)
    {
        $product = Product::find($id);
        
        if (!$product) {
          return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        return response()->json($product);
    }

    // Helper untuk verifikasi admin
    private function verifyAdmin(Request $request)
    {
        $authorization = $request->header('Authorization');
        if (!$authorization) {
            return response()->json(['message' => 'Unauthorized: Token is missing'], 401);
        }

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => $authorization,
            ])->get('http://localhost:3001/api/auth/verify');

            if ($response->failed()) {
                return response()->json(['message' => 'Unauthorized: Invalid token'], 401);
            }

            $userData = $response->json();
            if (!$userData || !isset($userData['valid']) || !$userData['valid'] || $userData['user']['role'] !== 'admin') {
                return response()->json(['message' => 'Forbidden: Hanya admin yang memiliki akses'], 403);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'Unauthorized: Gagal memverifikasi token ke Auth Service'], 401);
        }

        return null;
    }

    // 3. Menambah produk baru (Admin)
    public function store(Request $request)
    {
        $authError = $this->verifyAdmin($request);
        if ($authError) {
            return $authError;
        }

        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'product' => $product
        ], 201);
    }

    // 3.5. Mengubah data produk (Admin)
    public function update(Request $request, $id)
    {
        $authError = $this->verifyAdmin($request);
        if ($authError) {
            return $authError;
        }

        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return response()->json([
            'message' => 'Produk berhasil diubah',
            'product' => $product
        ], 200);
    }

    // 3.6. Menghapus produk (Admin)
    public function destroy(Request $request, $id)
    {
        $authError = $this->verifyAdmin($request);
        if ($authError) {
            return $authError;
        }

        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        $product->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus'
        ], 200);
    }

    // 4. Mengurangi stok produk (Dipanggil oleh Order Service)
    public function reduceStock(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        if ($product->stock < $request->quantity) {
            return response()->json([
                'message' => "Stok untuk produk {$product->name} tidak mencukupi"
            ], 400);
        }

        // Kurangi stok
        $product->stock -= $request->quantity;
        $product->save();

        return response()->json([
            'message' => 'Stok berhasil dikurangi',
            'product' => $product
        ]);
    }
}
