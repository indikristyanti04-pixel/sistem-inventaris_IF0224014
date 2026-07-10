<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // Halaman Barang Masuk
    public function masuk()
    {
        return view('transaksi.masuk');
    }

    // Halaman Barang Keluar
    public function keluar()
    {
        return view('transaksi.keluar');
    }

    // Get Data Transaksi (AJAX)
    public function getData(Request $request)
    {
        $jenis = $request->input('jenis', 'masuk');
        $transaksi = Transaksi::with('barang')
                            ->where('jenis', $jenis)
                            ->latest()
                            ->get();
        return response()->json($transaksi);
    }

    // Store Transaksi (AJAX)
    public function store(Request $request)
    {
        try {
            $request->validate([
                'barang_id' => 'required|exists:barang,id',
                'jumlah' => 'required|numeric|min:1',
                'keterangan' => 'nullable|string'
            ]);

            $barang = Barang::findOrFail($request->barang_id);
            $jenis = $request->input('jenis', 'masuk');

            // Update stok
            if ($jenis === 'masuk') {
                $barang->stok += $request->jumlah;
            } else {
                if ($barang->stok < $request->jumlah) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok tidak mencukupi! Stok tersedia: ' . $barang->stok
                    ]);
                }
                $barang->stok -= $request->jumlah;
            }
            $barang->save();

            // Simpan transaksi
            $transaksi = Transaksi::create([
                'barang_id' => $request->barang_id,
                'jenis' => $jenis,
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan,
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Transaksi ' . ($jenis === 'masuk' ? 'masuk' : 'keluar') . ' berhasil!',
                'data' => $transaksi,
                'stok_baru' => $barang->stok
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan transaksi: ' . $e->getMessage()
            ]);
        }
    }

    // Get Barang untuk dropdown
    public function getBarang()
    {
        $barang = Barang::select('id', 'kode_barang', 'nama_barang', 'stok')->get();
        return response()->json($barang);
    }

    // ==================== TAMBAHKAN METHOD INI ====================
    /**
     * Pembelian oleh Pembeli (AJAX)
     */
    public function beli(Request $request)
    {
        try {
            $request->validate([
                'barang_id' => 'required|exists:barang,id',
                'jumlah' => 'required|numeric|min:1',
            ]);

            $barang = Barang::findOrFail($request->barang_id);
            
            // Cek stok
            if ($barang->stok < $request->jumlah) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi! Stok tersedia: ' . $barang->stok
                ]);
            }

            // Kurangi stok
            $barang->stok -= $request->jumlah;
            $barang->save();

            // Simpan transaksi keluar
            $transaksi = Transaksi::create([
                'barang_id' => $request->barang_id,
                'jenis' => 'keluar',
                'jumlah' => $request->jumlah,
                'keterangan' => 'Pembelian oleh ' . auth()->user()->name,
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pembelian berhasil!',
                'data' => $transaksi,
                'stok_baru' => $barang->stok
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan pembelian: ' . $e->getMessage()
            ]);
        }
    }
}