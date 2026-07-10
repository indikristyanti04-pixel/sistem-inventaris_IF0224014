@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-truck"></i> Supplier</h4>
        @if(auth()->user()->role === 'admin')
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
            <i class="fas fa-plus"></i> Tambah Supplier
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
                        <th>Nama Supplier</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="supplier-table-body">
                    <tr><td colspan="6" class="text-center">Belum ada data</td></tr>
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
                <h5 class="modal-title">Tambah Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="tambahForm">
                    @csrf
                    <div class="mb-3">
                        <label for="nama_supplier" class="form-label">Nama Supplier</label>
                        <input type="text" class="form-control" id="nama_supplier" name="nama_supplier" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="telepon" class="form-label">Telepon</label>
                        <input type="text" class="form-control" id="telepon" name="telepon">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="simpanBtn">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function loadData() {
        fetch('/api/supplier', { headers: { 'Accept': 'application/json' } })
        .then(response => response.json())
        .then(data => {
            let html = '';
            if (data.length === 0) {
                html = '<tr><td colspan="6" class="text-center">Belum ada data</td></tr>';
            } else {
                data.forEach((item, index) => {
                    let actionHtml = '{{ auth()->user()->role }}' === 'admin' 
                        ? `<button class="btn btn-danger btn-sm delete-btn" data-id="${item.id}"><i class="fas fa-trash"></i></button>`
                        : `<span class="badge bg-secondary">Read Only</span>`;
                    html += `<tr>
                        <td>${index + 1}</td>
                        <td>${item.nama_supplier}</td>
                        <td>${item.alamat || '-'}</td>
                        <td>${item.telepon || '-'}</td>
                        <td>${item.email || '-'}</td>
                        <td>${actionHtml}</td>
                    </tr>`;
                });
            }
            document.getElementById('supplier-table-body').innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Gagal memuat data!', 'danger');
        });
    }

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
        const simpanBtn = document.getElementById('simpanBtn');
        if (simpanBtn) {
            simpanBtn.addEventListener('click', function() {
                const form = document.getElementById('tambahForm');
                const formData = new FormData(form);
                const nama = formData.get('nama_supplier');
                
                if (!nama) {
                    showAlert('Nama supplier wajib diisi!', 'danger');
                    return;
                }
                
                fetch('/api/supplier', {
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
                    } else {
                        showAlert(data.message || 'Gagal menambahkan data!', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Terjadi kesalahan!', 'danger');
                });
            });
        }
    });

    // ==================== HAPUS DATA ====================
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-btn')) {
            e.preventDefault();
            const id = e.target.closest('.delete-btn').getAttribute('data-id');
            if (confirm('Yakin hapus supplier ini?')) {
                fetch(`/api/supplier/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                        loadData();
                    } else {
                        showAlert(data.message || 'Gagal menghapus data!', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Terjadi kesalahan!', 'danger');
                });
            }
        }
    });

    document.addEventListener('DOMContentLoaded', function() { loadData(); });
</script>
@endsection