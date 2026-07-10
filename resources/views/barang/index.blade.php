@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">📋 Daftar Barang</h4>
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'petugas')
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
            <i class="fas fa-plus"></i> Tambah Barang
        </button>
        @endif
    </div>
    <div class="card-body">
        <div id="alert-container"></div>
        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="🔍 Cari barang...">
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr><th>No</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Aksi</th></tr>
                </thead>
                <tbody id="barang-table-body"><tr><td colspan="7" class="text-center">Belum ada data</td></tr></tbody>
            </table>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL TAMBAH -->
<!-- ============================================================ -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Tambah Barang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <form id="tambahForm">@csrf
                    <div class="mb-3"><label for="kode_barang">Kode Barang</label><input type="text" class="form-control" id="kode_barang" name="kode_barang" required></div>
                    <div class="mb-3"><label for="nama_barang">Nama Barang</label><input type="text" class="form-control" id="nama_barang" name="nama_barang" required></div>
                    <div class="mb-3"><label for="kategori_id">Kategori</label><input type="text" class="form-control" id="kategori_id" name="kategori_id" required></div>
                    <div class="row">
                        <div class="col-md-6"><div class="mb-3"><label for="stok">Stok</label><input type="number" class="form-control" id="stok" name="stok" required></div></div>
                        <div class="col-md-6"><div class="mb-3"><label for="harga">Harga</label><input type="number" class="form-control" id="harga" name="harga" required></div></div>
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

<!-- ============================================================ -->
<!-- MODAL EDIT -->
<!-- ============================================================ -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Edit Barang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <form id="editForm" action="" method="POST">
                    @csrf
                    <input type="hidden" id="edit_id" name="id">
                    <div class="mb-3"><label for="edit_kode_barang">Kode Barang</label><input type="text" class="form-control" id="edit_kode_barang" name="kode_barang" required></div>
                    <div class="mb-3"><label for="edit_nama_barang">Nama Barang</label><input type="text" class="form-control" id="edit_nama_barang" name="nama_barang" required></div>
                    <div class="mb-3"><label for="edit_kategori_id">Kategori</label><input type="text" class="form-control" id="edit_kategori_id" name="kategori_id" required></div>
                    <div class="row">
                        <div class="col-md-6"><div class="mb-3"><label for="edit_stok">Stok</label><input type="number" class="form-control" id="edit_stok" name="stok" required></div></div>
                        <div class="col-md-6"><div class="mb-3"><label for="edit_harga">Harga</label><input type="number" class="form-control" id="edit_harga" name="harga" required></div></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="updateBtn">Update</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL BELI (UNTUK PEMBELI) -->
<!-- ============================================================ -->
<div class="modal fade" id="beliModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">🛒 Beli Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="beliForm">
                    @csrf
                    <input type="hidden" id="beli_barang_id" name="barang_id">
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <p class="form-control" id="beli_nama_barang" style="background:#f8f9fa;"></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok Tersedia</label>
                        <p class="form-control" id="beli_stok_tersedia" style="background:#f8f9fa;"></p>
                    </div>
                    <div class="mb-3">
                        <label for="beli_jumlah" class="form-label">Jumlah Beli</label>
                        <input type="number" class="form-control" id="beli_jumlah" name="jumlah" min="1" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="beliBtn">Beli</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // ==================== LOAD DATA ====================
    function loadData() {
        fetch('/barang-data', { headers: { 'Accept': 'application/json' } })
        .then(response => response.json())
        .then(response => {
            const data = response.data, role = response.role;
            let html = '';
            if (data.length === 0) {
                html = '<tr><td colspan="7" class="text-center">Belum ada data</td></tr>';
            } else {
                data.forEach((item, index) => {
                    let actionHtml = '';
                    
                    // Hanya ADMIN yang bisa Edit & Hapus
                    if (role === 'admin') {
                        actionHtml = `
                            <button class="btn btn-warning btn-sm edit-btn" data-id="${item.id}"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-danger btn-sm delete-btn" data-id="${item.id}"><i class="fas fa-trash"></i></button>
                        `;
                    } 
                    // PEMBELI: Tombol Beli
                    else if (role === 'pembeli') {
                        actionHtml = `
                            <button class="btn btn-success btn-sm beli-btn" data-id="${item.id}" data-nama="${item.nama_barang}" data-stok="${item.stok}">
                                <i class="fas fa-shopping-cart"></i> Beli
                            </button>
                        `;
                    } 
                    // PETUGAS & LAINNYA: Read Only
                    else {
                        actionHtml = `<span class="badge bg-secondary">Read Only</span>`;
                    }
                    
                    html += `<tr>
                        <td>${index + 1}</td>
                        <td>${item.kode_barang}</td>
                        <td>${item.nama_barang}</td>
                        <td>${item.kategori_id}</td>
                        <td>${item.stok}</td>
                        <td>Rp ${new Intl.NumberFormat('id-ID').format(item.harga)}</td>
                        <td>${actionHtml}</td>
                    </tr>`;
                });
            }
            document.getElementById('barang-table-body').innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Gagal memuat data!', 'danger');
        });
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
        const simpanBtn = document.getElementById('simpanBtn');
        if (simpanBtn) {
            simpanBtn.addEventListener('click', function() {
                const form = document.getElementById('tambahForm');
                const formData = new FormData(form);
                
                const kode = formData.get('kode_barang');
                const nama = formData.get('nama_barang');
                const kategori_id = formData.get('kategori_id');
                const stok = formData.get('stok');
                const harga = formData.get('harga');
                
                if (!kode || !nama || !kategori_id || !stok || !harga) {
                    showAlert('Semua field wajib diisi!', 'danger');
                    return;
                }
                
                fetch('/ajax/barang', {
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

    // ==================== EDIT DATA ====================
    document.addEventListener('click', function(e) {
        if (e.target.closest('.edit-btn')) {
            const id = e.target.closest('.edit-btn').getAttribute('data-id');
            fetch(`/barang/${id}/edit`, { headers: { 'Accept': 'application/json' } })
            .then(response => response.json())
            .then(data => {
                document.getElementById('edit_id').value = data.id;
                document.getElementById('edit_kode_barang').value = data.kode_barang;
                document.getElementById('edit_nama_barang').value = data.nama_barang;
                document.getElementById('edit_kategori_id').value = data.kategori_id;
                document.getElementById('edit_stok').value = data.stok;
                document.getElementById('edit_harga').value = data.harga;
                const editModal = new bootstrap.Modal(document.getElementById('editModal'));
                editModal.show();
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Gagal mengambil data!', 'danger');
            });
        }
    });

    // ==================== UPDATE DATA ====================
    document.getElementById('updateBtn').addEventListener('click', function() {
        const id = document.getElementById('edit_id').value;
        const form = document.getElementById('editForm');
        const formData = new FormData(form);
        
        const kode = document.getElementById('edit_kode_barang').value;
        const nama = document.getElementById('edit_nama_barang').value;
        const kategori_id = document.getElementById('edit_kategori_id').value;
        const stok = document.getElementById('edit_stok').value;
        const harga = document.getElementById('edit_harga').value;
        
        if (!kode || !nama || !kategori_id || !stok || !harga) {
            showAlert('Semua field wajib diisi!', 'danger');
            return;
        }
        
        fetch(`/ajax/barang/update/${id}`, {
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
                const modal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
                if (modal) modal.hide();
                loadData();
            } else {
                showAlert(data.message || 'Gagal mengupdate data!', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Terjadi kesalahan!', 'danger');
        });
    });

    // ==================== HAPUS DATA ====================
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-btn')) {
            e.preventDefault();
            const id = e.target.closest('.delete-btn').getAttribute('data-id');
            if (confirm('Yakin hapus data ini?')) {
                fetch(`/ajax/barang/${id}/delete`, {
                    method: 'POST',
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

    // ==================== BELI BARANG (UNTUK PEMBELI) ====================
    document.addEventListener('click', function(e) {
        if (e.target.closest('.beli-btn')) {
            const id = e.target.closest('.beli-btn').getAttribute('data-id');
            const nama = e.target.closest('.beli-btn').getAttribute('data-nama');
            const stok = e.target.closest('.beli-btn').getAttribute('data-stok');
            
            document.getElementById('beli_barang_id').value = id;
            document.getElementById('beli_nama_barang').textContent = nama;
            document.getElementById('beli_stok_tersedia').textContent = stok + ' unit';
            document.getElementById('beli_jumlah').value = 1;
            document.getElementById('beli_jumlah').max = stok;
            
            const beliModal = new bootstrap.Modal(document.getElementById('beliModal'));
            beliModal.show();
        }
    });

    document.getElementById('beliBtn').addEventListener('click', function() {
        const form = document.getElementById('beliForm');
        const formData = new FormData(form);
        const jumlah = parseInt(formData.get('jumlah'));
        const stokTersedia = parseInt(document.getElementById('beli_stok_tersedia').textContent);
        
        if (!jumlah || jumlah < 1) {
            showAlert('Jumlah minimal 1!', 'danger');
            return;
        }
        
        if (jumlah > stokTersedia) {
            showAlert('Stok tidak mencukupi!', 'danger');
            return;
        }
        
        fetch('/api/pembeli/beli', {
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
                const modal = bootstrap.Modal.getInstance(document.getElementById('beliModal'));
                if (modal) modal.hide();
                loadData();
            } else {
                showAlert(data.message || 'Gagal melakukan pembelian!', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Terjadi kesalahan!', 'danger');
        });
    });

    // ==================== LIVE SEARCH ====================
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const search = this.value.trim();
        if (search === '') { loadData(); return; }
        fetch(`/barang/search?search=${search}`, { headers: { 'Accept': 'application/json' } })
        .then(response => response.json())
        .then(response => {
            const data = response.data, role = response.role;
            let html = '';
            if (data.length === 0) html = '<tr><td colspan="7" class="text-center">Data tidak ditemukan</td></tr>';
            else data.forEach((item, index) => {
                let actionHtml = '';
                
                if (role === 'admin' || role === 'petugas') {
                    actionHtml = `
                        <button class="btn btn-warning btn-sm edit-btn" data-id="${item.id}"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-danger btn-sm delete-btn" data-id="${item.id}"><i class="fas fa-trash"></i></button>
                    `;
                } else if (role === 'pembeli') {
                    actionHtml = `
                        <button class="btn btn-success btn-sm beli-btn" data-id="${item.id}" data-nama="${item.nama_barang}" data-stok="${item.stok}">
                            <i class="fas fa-shopping-cart"></i> Beli
                        </button>
                    `;
                } else {
                    actionHtml = `<span class="badge bg-secondary">Read Only</span>`;
                }
                
                html += `<tr>
                    <td>${index + 1}</td>
                    <td>${item.kode_barang}</td>
                    <td>${item.nama_barang}</td>
                    <td>${item.kategori_id}</td>
                    <td>${item.stok}</td>
                    <td>Rp ${new Intl.NumberFormat('id-ID').format(item.harga)}</td>
                    <td>${actionHtml}</td>
                </tr>`;
            });
            document.getElementById('barang-table-body').innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Gagal mencari data!', 'danger');
        });
    });

    // ==================== DOMContentLoaded ====================
    document.addEventListener('DOMContentLoaded', function() { loadData(); });
</script>
@endsection