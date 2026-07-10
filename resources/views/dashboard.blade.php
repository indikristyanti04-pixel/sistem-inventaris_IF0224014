@extends('layout')

@section('title', 'Dashboard - Sistem Inventaris')

@section('content')

<!-- Sapaan -->
<div class="d-flex justify-content-between align-items-start flex-wrap mb-4">
    <div>
        <h3 class="mb-1">Halo, {{ $user->name }} 👋</h3>
        <p class="text-muted mb-0">
            Anda masuk sebagai
            <span class="badge {{ $user->role === 'admin' ? 'bg-warning text-dark' : 'bg-info text-dark' }}">
                {{ $user->role === 'admin' ? 'Administrator' : 'Petugas' }}
            </span>
            &middot; {{ now()->translatedFormat('l, d F Y') }}
        </p>
    </div>
    <form method="POST" action="{{ route('logout') }}" class="mt-2 mt-sm-0">
        @csrf
        <button type="submit" class="btn btn-outline-danger">
            <i class="fas fa-right-from-bracket me-1"></i> Logout
        </button>
    </form>
</div>

<!-- Kartu Statistik -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 me-3">
                    <i class="fas fa-boxes-stacked fa-lg"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Barang</div>
                    <div class="fs-4 fw-bold">{{ $totalBarang }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-success bg-opacity-10 text-success p-3 me-3">
                    <i class="fas fa-warehouse fa-lg"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Stok</div>
                    <div class="fs-4 fw-bold">{{ $totalStok ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-info bg-opacity-10 text-info p-3 me-3">
                    <i class="fas fa-tags fa-lg"></i>
                </div>
                <div>
                    <div class="text-muted small">Kategori</div>
                    <div class="fs-4 fw-bold">{{ $totalKategori }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-3 me-3">
                    <i class="fas fa-triangle-exclamation fa-lg"></i>
                </div>
                <div>
                    <div class="text-muted small">Stok Menipis (&le;5)</div>
                    <div class="fs-4 fw-bold">{{ $stokMenipis }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Aksi Cepat -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white">
                <strong><i class="fas fa-bolt me-1"></i> Aksi Cepat</strong>
            </div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('barang.index') }}" class="btn btn-primary">
                    <i class="fas fa-list me-1"></i> Lihat Data Barang
                </a>

                @if($user->role === 'admin')
                    <a href="{{ route('barang.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-1"></i> Tambah Barang
                    </a>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-user-gear me-1"></i> Kelola Profil
                    </a>
                @else
                    <div class="alert alert-light border small mb-0">
                        <i class="fas fa-circle-info me-1"></i>
                        Sebagai petugas, Anda dapat melihat dan mencari data barang. Penambahan &amp; pengeditan barang hanya dapat dilakukan oleh admin.
                    </div>
                @endif

                <hr class="my-2">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="fas fa-right-from-bracket me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        @if($user->role === 'admin' && !is_null($totalPetugas))
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary p-3 me-3">
                    <i class="fas fa-users fa-lg"></i>
                </div>
                <div>
                    <div class="text-muted small">Jumlah Petugas</div>
                    <div class="fs-4 fw-bold">{{ $totalPetugas }}</div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Barang Terbaru -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong><i class="fas fa-clock-rotate-left me-1"></i> Barang Terbaru Ditambahkan</strong>
                <a href="{{ route('barang.index') }}" class="small">Lihat semua &rarr;</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th class="text-end">Stok</th>
                                <th class="text-end">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangTerbaru as $barang)
                                <tr>
                                    <td>{{ $barang->kode_barang }}</td>
                                    <td>{{ $barang->nama_barang }}</td>
                                    <td>{{ $barang->kategori }}</td>
                                    <td class="text-end">
                                        <span class="badge {{ $barang->stok <= 5 ? 'bg-danger' : 'bg-success' }}">
                                            {{ $barang->stok }}
                                        </span>
                                    </td>
                                    <td class="text-end">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada data barang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection