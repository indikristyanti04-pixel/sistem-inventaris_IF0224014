@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <h3>Selamat Datang, {{ Auth::user()->name }}!</h3>
                <p class="mb-0">Anda login sebagai <strong>{{ ucfirst(Auth::user()->role) }}</strong></p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5><i class="fas fa-box"></i> Total Barang</h5>
                <h2 id="total-barang">0</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5><i class="fas fa-tags"></i> Kategori</h5>
                <h2 id="total-kategori">0</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5><i class="fas fa-truck"></i> Supplier</h5>
                <h2 id="total-supplier">0</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5><i class="fas fa-exchange-alt"></i> Transaksi</h5>
                <h2 id="total-transaksi">0</h2>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-chart-bar"></i> Grafik Stok Barang</div>
            <div class="card-body">
                <canvas id="stokChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-cloud"></i> Kurs USD → IDR</div>
            <div class="card-body">
                <h3 class="text-center" id="kurs-dollar">Loading...</h3>
                <p class="text-muted text-center">Update: <span id="kurs-update"></span></p>
                <hr>
                <h6 class="text-center">💰 Harga Emas</h6>
                <h5 class="text-center" id="harga-emas">USD 1,950.00</h5>
                <p class="text-center text-muted" style="font-size:12px;"><span class="text-success">▲ 0.5%</span> (Data Statis)</p>
            </div>
        </div>
    </div>

    <div class="col-12 mt-3">
        <div class="card">
            <div class="card-header"><i class="fas fa-exclamation-triangle text-warning"></i> Stok Menipis (≤ 5)</div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead><tr><th>Kode</th><th>Nama Barang</th><th>Stok</th><th>Kategori</th></tr></thead>
                    <tbody id="stok-menipis-body"><tr><td colspan="4" class="text-center">Loading...</td></tr></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function loadDashboard() {
        // Stats (Total Barang, Kategori, Supplier, Transaksi)
        fetch('/api/dashboard/stats')
            .then(res => {
                if (!res.ok) throw new Error('Network response was not ok');
                return res.json();
            })
            .then(data => {
                console.log('Stats data:', data);
                document.getElementById('total-barang').textContent = data.total_barang || 0;
                document.getElementById('total-kategori').textContent = data.total_kategori || 0;
                document.getElementById('total-supplier').textContent = data.total_supplier || 0;
                document.getElementById('total-transaksi').textContent = data.total_transaksi || 0;
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('total-barang').textContent = 'Error';
                document.getElementById('total-kategori').textContent = 'Error';
                document.getElementById('total-supplier').textContent = 'Error';
                document.getElementById('total-transaksi').textContent = 'Error';
            });

        // Stok Menipis
        fetch('/api/barang/stok-menipis')
            .then(res => {
                if (!res.ok) throw new Error('Network response was not ok');
                return res.json();
            })
            .then(data => {
                console.log('Stok menipis data:', data);
                let html = '';
                if (data.length === 0) {
                    html = '<tr><td colspan="4" class="text-center">Semua stok aman ✅</td></tr>';
                } else {
                    data.forEach(item => {
                        html += `<tr>
                            <td>${item.kode_barang}</td>
                            <td>${item.nama_barang}</td>
                            <td><span class="badge bg-danger">${item.stok}</span></td>
                            <td>${item.kategori_id || '-'}</td>
                        </tr>`;
                    });
                }
                document.getElementById('stok-menipis-body').innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('stok-menipis-body').innerHTML = '<tr><td colspan="4" class="text-center">Gagal memuat data</td></tr>';
            });

        // Kurs Dollar
        fetch('/api/kurs-dollar')
            .then(res => {
                if (!res.ok) throw new Error('Network response was not ok');
                return res.json();
            })
            .then(data => {
                console.log('Kurs data:', data);
                if (data.success) {
                    document.getElementById('kurs-dollar').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(data.usd_idr)}`;
                    document.getElementById('kurs-update').textContent = data.update;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('kurs-dollar').textContent = 'Gagal load';
            });

        // Harga Emas
        document.getElementById('harga-emas').textContent = 'USD 1,950.00';
    }

    function loadChart() {
        fetch('/api/barang/chart')
            .then(res => {
                if (!res.ok) throw new Error('Network response was not ok');
                return res.json();
            })
            .then(data => {
                console.log('Chart data:', data);
                const ctx = document.getElementById('stokChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.nama_barang || [],
                        datasets: [{
                            label: 'Stok',
                            data: data.stok || [],
                            backgroundColor: 'rgba(54,162,235,0.6)',
                            borderColor: 'rgba(54,162,235,1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('stokChart').innerHTML = '<p class="text-center text-danger">Gagal memuat grafik</p>';
            });
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadDashboard();
        loadChart();
    });
</script>
@endsection