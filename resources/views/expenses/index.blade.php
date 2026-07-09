@extends('layouts.app')

@section('title', 'Manajemen Pengeluaran')

@section('content')
<div class="row">
    <div class="col-12 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3 class="fw-bold text-dark mb-0">Pengeluaran Operasional</h3>
            <p class="text-muted mb-0">Catat dan kelola pengeluaran operasional usaha laundry</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('expenses.categories') }}" class="btn btn-outline-premium px-3">
                <i class="fa-solid fa-tags me-1"></i> Kelola Kategori
            </a>
            <button type="button" class="btn btn-premium px-4" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                <i class="fa-solid fa-plus me-1"></i> Catat Pengeluaran
            </button>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Summary Card & Filters -->
<div class="row">
    <div class="col-lg-4 col-12 mb-4">
        <div class="card card-premium h-100" style="background: linear-gradient(135deg, #1e1b4b 0%, #311042 100%); color: #fff;">
            <div class="card-body p-4 d-flex flex-column justify-content-center">
                <span class="fs-6 text-gray-300 uppercase fw-bold tracking-wider d-block mb-1">Total Pengeluaran Sesuai Filter</span>
                <span class="fs-1 fw-extrabold" style="font-weight: 800;">Rp {{ number_format($expenses->sum('amount'), 0, ',', '.') }}</span>
                <small class="text-gray-400 mt-2 d-block"><i class="fa-solid fa-info-circle me-1"></i> Terhitung otomatis berdasarkan filter tanggal dan kategori terpilih di samping.</small>
            </div>
        </div>
    </div>

    <div class="col-lg-8 col-12 mb-4">
        <div class="card card-premium h-100">
            <div class="card-premium-header">
                <span class="fs-6 fw-bold"><i class="fa-solid fa-filter text-indigo me-2"></i>Filter Pengeluaran</span>
            </div>
            <div class="card-premium-body">
                <form action="{{ route('expenses.index') }}" method="GET" class="row g-3">
                    <div class="col-md-6 col-12">
                        <label for="category_id" class="form-label fw-semibold">Kategori Pengeluaran</label>
                        <select class="form-select" id="category_id" name="category_id">
                            <option value="all">-- Semua Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 col-12">
                        <label class="form-label fw-semibold">Rentang Tanggal</label>
                        <div class="d-flex gap-2 flex-wrap flex-md-nowrap align-items-center">
                            <input type="date" class="form-control date-filter p-2" id="start_date" name="start_date" value="{{ request('start_date') }}" style="font-size: 0.85rem;">
                            <span class="d-none d-md-inline fw-bold text-muted">-</span>
                            <input type="date" class="form-control date-filter p-2" id="end_date" name="end_date" value="{{ request('end_date') }}" style="font-size: 0.85rem;">
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                        <a href="{{ route('expenses.index') }}" class="btn btn-light px-3">Reset</a>
                        <button type="submit" class="btn btn-premium px-4">Cari & Saring <i class="fa-solid fa-filter ms-1"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- List of Expenses -->
<div class="row">
    <div class="col-12">
        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-list text-indigo me-2"></i>Catatan Pengeluaran</span>
            </div>
            <div class="card-premium-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0 datatable w-100">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Pengeluaran</th>
                                <th>Kategori</th>
                                <th>Deskripsi</th>
                                <th class="text-end">Jumlah Pengeluaran</th>
                                <th style="width: 150px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($expenses as $e)
                                <tr>
                                    <td><span class="fw-semibold text-dark">{{ $e->date->format('d M Y') }}</span></td>
                                    <td><span class="fw-bold text-dark">{{ $e->name }}</span></td>
                                    <td><span class="badge bg-secondary">{{ $e->category->name }}</span></td>
                                    <td>{{ $e->description ?? '-' }}</td>
                                    <td class="text-end fw-extrabold text-danger" style="font-weight: 700;">Rp {{ number_format($e->amount, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('expenses.edit', $e->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger delete-btn" data-id="{{ $e->id }}" data-name="{{ $e->name }}" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                            <form id="delete-form-{{ $e->id }}" action="{{ route('expenses.destroy', $e->id) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Catat Pengeluaran Baru -->
<div class="modal fade" id="addExpenseModal" tabindex="-1" aria-labelledby="addExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="addExpenseModalLabel"><i class="fa-solid fa-wallet text-indigo me-2"></i>Catat Pengeluaran Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('expenses.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modal_category_id" class="form-label fw-semibold">Pilih Kategori <span class="text-danger">*</span></label>
                        <select class="form-select" id="modal_category_id" name="expense_category_id" required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Pengeluaran / Barang <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Contoh: Pembelian Parfum Pewangi" required>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label fw-semibold">Jumlah Pengeluaran (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control" id="amount" name="amount" placeholder="Contoh: 150000" min="0.01" required>
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label fw-semibold">Tanggal Pengeluaran <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="date" name="date" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Keterangan Tambahan</label>
                        <textarea class="form-control" id="description" name="description" rows="2" placeholder="Detail pengeluaran (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-premium">Simpan Pengeluaran <i class="fa-solid fa-save ms-1"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $(".delete-btn").click(function() {
            var expId = $(this).data("id");
            var expName = $(this).data("name");
            
            Swal.fire({
                title: 'Hapus Catatan Pengeluaran',
                text: "Apakah Anda yakin ingin menghapus catatan pengeluaran '" + expName + "'?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#cbd5e1',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#delete-form-' + expId).submit();
                }
            });
        });
    });
</script>
@endsection
