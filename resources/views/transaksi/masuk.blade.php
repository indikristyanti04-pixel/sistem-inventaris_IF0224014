@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0 text-success"><i class="fas fa-arrow-down"></i> Barang Masuk</h4>
        @if(auth()->user()->role === 'admin')
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahModal">
            <i class="fas fa-plus"></i> Tambah Barang Masuk
        </button>
        @endif
    </div>
    <div class="card-body">
        <div id="alert-container"></div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody id="transaksi-table-body">
                    <tr><td colspan="7" class="text-center">Belum ada transaksi masuk</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Barang Masuk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="tambahForm">
                    @csrf
                    <input type="hidden" name="jenis" value="masuk">
                    <div class="mb-3">
                        <label for="barang_id" class="form-label">Pilih Barang</label>
                        <select class="form-control" id="barang_id" name="barang_id" required>
                            <option value="">-- Pilih Barang --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="simpanBtn">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // ==================== LOAD DATA ====================
    function loadData() {
        fetch('/api/transaksi?jenis=masuk', { headers: { 'Accept': 'application/json' } })
        .then(response => response.json())
        .then(data => {
            let html = '';
            if (data.length === 0) {
                html = '<tr><td colspan="7" class="text-center">Belum ada transaksi masuk</td></tr>';
            } else {
                data.forEach((item, index) => {
                    html += `<tr>
                        <td>${index + 1}</td>
                        <td>${item.barang ? item.barang.kode_barang : '-'}</td>
                        <td>${item.barang ? item.barang.nama_barang : '-'}</td>
                        <td><span class="badge bg-success">+${item.jumlah}</span></td>
                        <td>${item.keterangan || '-'}</td>
                        <td>${new Date(item.created_at).toLocaleDateString('id-ID')}</td>
                        <td>${item.user ? item.user.name : '-'}</td>
                    </tr>`;
                });
            }
            document.getElementById('transaksi-table-body').innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Gagal memuat data!', 'danger');
        });
    }

    // ==================== LOAD BARANG ====================
    function loadBarang() {
        fetch('/api/barang-list', { headers: { 'Accept': 'application/json' } })
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('barang_id');
            select.innerHTML = '<option value="">-- Pilih Barang --</option>';
            data.forEach(item => {
                select.innerHTML += `<option value="${item.id}">${item.kode_barang} - ${item.nama_barang} (Stok: ${item.stok})</option>`;
            });
        })
        .catch(error => console.error('Error:', error));
    }

    // ==================== SHOW ALERT ====================
    function showAlert(message, type = 'success') {
        const alertContainer = document.getElementById('alert-container');
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        alertContainer.innerHTML = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        setTimeout(() => { alertContainer.innerHTML = ''; }, 4000);
    }

    // ==================== TAMBAH DATA ====================
    document.addEventListener('DOMContentLoaded', function() {
        loadData();
        loadBarang();

        const simpanBtn = document.getElementById('simpanBtn');
        if (simpanBtn) {
            simpanBtn.addEventListener('click', function() {
                const form = document.getElementById('tambahForm');
                const formData = new FormData(form);
                
                const barang_id = formData.get('barang_id');
                const jumlah = formData.get('jumlah');
                
                if (!barang_id || !jumlah) {
                    showAlert('Pilih barang dan isi jumlah!', 'danger');
                    return;
                }
                
                fetch('/api/transaksi', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                        form.reset();
                        const modal = bootstrap.Modal.getInstance(document.getElementById('tambahModal'));
                        if (modal) modal.hide();
                        loadData();
                        loadBarang();
                    } else {
                        showAlert(data.message || 'Gagal melakukan transaksi!', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Terjadi kesalahan!', 'danger');
                });
            });
        }
    });
</script>
@endsection