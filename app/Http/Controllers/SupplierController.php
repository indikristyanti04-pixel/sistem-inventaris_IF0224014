<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Halaman Index
    public function index()
    {
        return view('supplier.index');
    }

    // Get Data (AJAX)
    public function getData()
    {
        $supplier = Supplier::all();
        return response()->json($supplier);
    }

    // Store (AJAX)
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama_supplier' => 'required|unique:suppliers,nama_supplier',
                'alamat' => 'nullable|string',
                'telepon' => 'nullable|string',
                'email' => 'nullable|email|unique:suppliers,email'
            ]);

            $supplier = Supplier::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Supplier berhasil ditambahkan!',
                'data' => $supplier
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan supplier: ' . $e->getMessage()
            ]);
        }
    }

    // Destroy (AJAX)
    public function destroy($id)
    {
        try {
            $supplier = Supplier::findOrFail($id);
            $supplier->delete();

            return response()->json([
                'success' => true,
                'message' => 'Supplier berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus supplier!'
            ]);
        }
    }
}