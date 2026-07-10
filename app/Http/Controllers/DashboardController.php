<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard utama.
     * Satu tampilan yang sama untuk admin & petugas,
     * tetapi konten (statistik & aksi cepat) menyesuaikan role.
     */
    public function index()
    {
        $user = Auth::user();

        $totalBarang   = Barang::count();
        $totalStok     = Barang::sum('stok');
        $totalKategori = Barang::distinct('kategori_id')->count('kategori_id');
        $stokMenipis   = Barang::where('stok', '<=', 5)->count();

        $barangTerbaru = Barang::latest()->take(5)->get();

        // Statistik tambahan khusus admin
        $totalPetugas = null;
        if ($user->role === 'admin') {
            $totalPetugas = User::where('role', 'petugas')->count();
        }

        return view('dashboard.index', compact(
            'user',
            'totalBarang',
            'totalStok',
            'totalKategori',
            'stokMenipis',
            'barangTerbaru',
            'totalPetugas'
        ));
    }
}