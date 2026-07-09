@extends('layouts.app')

@section('title', 'Kategori Pengeluaran')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <a href="{{ route('expenses.index') }}" class="text-decoration-none text-muted">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Pengeluaran
        </a>
        <h3 class="fw-bold text-dark mt-2 mb-0">Kategori Pengeluaran</h3>
        <p class="text-muted">Kelola kategori untuk pengelompokan biaya operasional laundry</p>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <!-- Form Tambah (Kiri) -->
    <div class="col-md-4 col-12 mb-4">
        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-6 fw-bold"><i class="fa-solid fa-plus text-indigo me-2"></i>Tambah Kategori</span>
            </div>
            <div class="card-premium-body">
                <form action="{{ route('expenses.storeCategory') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Contoh: Listrik & Air" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-premium w-100">
                        Simpan Kategori <i class="fa-solid fa-save ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Kategori (Kanan) -->
    <div class="col-md-8 col-12 mb-4">
        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-tags text-indigo me-2"></i>Daftar Kategori</span>
            </div>
            <div class="card-premium-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0 datatable">
                        <thead>
                            <tr>
                                <th style="width: 80px;">No</th>
                                <th>Nama Kategori</th>
                                <th>Jumlah Catatan Biaya</th>
                                <th style="width: 150px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $index => $c)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><span class="fw-bold text-dark">{{ $c->name }}</span></td>
                                    <td><span class="badge bg-indigo">{{ $c->expenses_count }} Catatan</span></td>
                                    <td class="text-center">
                                        @if ($c->expenses_count === 0)
                                            <button type="button" class="btn btn-sm btn-outline-danger delete-btn" data-id="{{ $c->id }}" data-name="{{ $c->name }}">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                            <form id="delete-form-{{ $c->id }}" action="{{ route('expenses.destroyCategory', $c->id) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        @else
                                            <span class="text-muted fs-xs">Sedang digunakan</span>
                                        @endif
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
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $(".delete-btn").click(function() {
            var catId = $(this).data("id");
            var catName = $(this).data("name");
            
            Swal.fire({
                title: 'Hapus Kategori',
                text: "Apakah Anda yakin ingin menghapus kategori '" + catName + "'?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#cbd5e1',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#delete-form-' + catId).submit();
                }
            });
        });
    });
</script>
@endsection
