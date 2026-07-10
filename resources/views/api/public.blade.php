@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h4><i class="fas fa-cloud"></i> Data Dari API Public (Nilai Tambah)</h4>
        <p class="text-muted">Data ini diambil dari API eksternal sebagai nilai tambah tugas akhir</p>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white"><i class="fas fa-dollar-sign"></i> Kurs Mata Uang</div>
            <div class="card-body" id="kurs-data">
                <p class="text-center">Loading...</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white"><i class="fas fa-crown"></i> Harga Emas</div>
            <div class="card-body" id="emas-data">
                <p class="text-center">Loading...</p>
            </div>
        </div>
    </div>
</div>

<script>
    function loadAPIData() {
        // Kurs
        fetch('/api/kurs-dollar')
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('kurs-data').innerHTML = `
                        <h4>USD → IDR: <span class="text-primary">Rp ${new Intl.NumberFormat('id-ID').format(data.usd_idr)}</span></h4>
                        <p><small>Update: ${data.update}</small></p>
                    `;
                }
            })
            .catch(() => {
                document.getElementById('kurs-data').innerHTML = '<p class="text-danger">Gagal load data kurs</p>';
            });

        // Emas
        fetch('/api/emas')
            .then(res => res.json())
            .then(data => {
                if (data.success && data.data.length > 0) {
                    let html = '<div class="row">';
                    data.data.forEach(item => {
                        html += `
                            <div class="col-md-6 mb-2">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>${item.nama}</h6>
                                        <strong>USD ${item.harga}</strong>
                                        <p class="text-${item.perubahan > 0 ? 'success' : 'danger'}">
                                            ${item.perubahan > 0 ? '▲' : '▼'} ${Math.abs(item.perubahan)}%
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    document.getElementById('emas-data').innerHTML = html;
                }
            })
            .catch(() => {
                document.getElementById('emas-data').innerHTML = '<p class="text-danger">Gagal load data emas</p>';
            });
    }

    document.addEventListener('DOMContentLoaded', loadAPIData);
</script>
@endsection