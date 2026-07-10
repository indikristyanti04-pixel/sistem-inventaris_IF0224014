<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // Halaman Index
    public function index()
    {
        return view('kategori.index');
    }

    // Get Data (AJAX)
    public function getData()
    {
        $kategori = Kategori::withCount('barang')->get();
        return response()->json($kategori);
    }

    // Store (AJAX)
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama_kategori' => 'required|unique:kategoris,nama_kategori'
            ]);

            $kategori = Kategori::create([
                'nama_kategori' => $request->nama_kategori
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil ditambahkan!',
                'data' => $kategori
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan kategori: ' . $e->getMessage()
            ]);
        }
    }

    // Destroy (AJAX)
    public function destroy($id)
    {
        try {
            $kategori = Kategori::findOrFail($id);
            
            // Cek apakah kategori memiliki barang
            if ($kategori->barang()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak bisa dihapus karena masih memiliki barang!'
                ]);
            }

            $kategori->delete();

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus kategori!'
            ]);
        }
    }
}