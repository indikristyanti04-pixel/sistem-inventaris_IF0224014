<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        return view('barang.index');
    }

    public function getData()
    {
        $barang = Barang::all();
        $role = auth()->user()->role;
        
        return response()->json([
            'data' => $barang,
            'role' => $role
        ]);
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $barang = Barang::where('nama_barang', 'LIKE', "%{$search}%")
                    ->orWhere('kode_barang', 'LIKE', "%{$search}%")
                    ->orWhere('kategori_id', 'LIKE', "%{$search}%")
                    ->get();

        return response()->json([
            'data' => $barang,
            'role' => auth()->user()->role
        ]);
    }

    public function edit($id)
    {
        try {
            $barang = Barang::findOrFail($id);
            return response()->json($barang);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Data tidak ditemukan!'
            ], 404);
        }
    }

    public function ajaxStore(Request $request)
    {
        try {
            $request->validate([
                'kode_barang' => 'required|unique:barang',
                'nama_barang' => 'required',
                'kategori_id' => 'required',
                'stok' => 'required|numeric|min:0',
                'harga' => 'required|numeric|min:0',
            ]);

            $barang = Barang::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil ditambahkan!',
                'data' => $barang
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    public function ajaxUpdate(Request $request, $id)
    {
        try {
            $barang = Barang::findOrFail($id);
            
            $request->validate([
                'kode_barang' => 'required|unique:barang,kode_barang,' . $id,
                'nama_barang' => 'required',
                'kategori_id' => 'required',
                'stok' => 'required|numeric|min:0',
                'harga' => 'required|numeric|min:0',
            ]);

            $barang->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil diupdate!',
                'data' => $barang
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    public function ajaxDelete(Request $request, $id)
    {
        try {
            $barang = Barang::findOrFail($id);
            $barang->delete();

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
}