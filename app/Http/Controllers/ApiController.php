<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiController extends Controller
{
    public function stats()
    {
        return response()->json([
            'total_barang' => Barang::count(),
            'total_kategori' => Kategori::count(),
            'total_supplier' => Supplier::count(),
            'total_transaksi' => Transaksi::count(),
        ]);
    }

    public function stokMenipis()
    {
        $barang = Barang::where('stok', '<=', 5)->get();
        return response()->json($barang);
    }

    public function chart()
    {
        $barang = Barang::select('nama_barang', 'stok')->limit(10)->get();
        return response()->json([
            'nama_barang' => $barang->pluck('nama_barang'),
            'stok' => $barang->pluck('stok'),
        ]);
    }

    public function kursDollar()
    {
        try {
            $response = Http::timeout(5)->get('https://api.exchangerate-api.com/v4/latest/USD');
            $data = $response->json();
            
            return response()->json([
                'success' => true,
                'usd_idr' => $data['rates']['IDR'] ?? 0,
                'update' => date('d-m-Y H:i:s'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal load data kurs'
            ]);
        }
    }

    public function emas()
    {
        return response()->json([
            'success' => true,
            'data' => [
                ['nama' => 'Emas', 'harga' => '1,950.00', 'perubahan' => 0.5],
                ['nama' => 'Perak', 'harga' => '24.50', 'perubahan' => 0.2],
            ]
        ]);
    }

    public function publicPage()
    {
        return view('api.public');
    }
}