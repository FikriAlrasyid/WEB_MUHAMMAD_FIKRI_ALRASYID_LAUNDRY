@extends('layouts.app')

@section('title', 'Manajemen Layanan (Services)')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0">Manajemen Layanan</h3>
                <p class="text-muted mb-0">Kelola daftar layanan dan harga laundry</p>
            </div>
            <a href="{{ route('services.create') }}" class="btn btn-premium">
                <i class="fa-solid fa-plus me-2"></i> Tambah Layanan Baru
            </a>
        </div>

        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-bell-concierge text-indigo me-2"></i>Daftar Layanan</span>
            </div>
            <div class="card-premium-body">
                <div class="table-responsive">
                    <table class="table table-hover table-custom table-striped datatable align-middle w-100">
                        <thead>
                            <tr>
                                <th style="width: 80px;">No</th>
                                <th>Nama Layanan</th>
                                <th>Tarif / Harga</th>
                                <th>Estimasi Kerja</th>
                                <th>Deskripsi</th>
                                <th style="width: 180px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($services as $index => $s)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $s->name }}</div>
                                        <small class="text-muted">ID: #{{ $s->id }}</small>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success">
                                            Rp {{ number_format($s->price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-muted" style="font-size: 0.8rem;">/ kg</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $s->duration_value }} {{ $s->duration_unit === 'days' ? 'Hari' : 'Jam' }}
                                        </span>
                                    </td>
                                    <td>{{ $s->description ?? '-' }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('services.edit', $s->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </a>
                                            
                                            <button type="button" class="btn btn-sm btn-outline-danger delete-btn" data-id="{{ $s->id }}" data-name="{{ $s->name }}" title="Hapus">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                            
                                            <form id="delete-form-{{ $s->id }}" action="{{ route('services.destroy', $s->id) }}" method="POST" class="d-none">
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
                <div class="mt-3">
                    {{ $services->withQueryString()->links('pagination::bootstrap-5') }}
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
            var serviceId = $(this).data("id");
            var serviceName = $(this).data("name");
            
            Swal.fire({
                title: 'Hapus Layanan',
                text: "Apakah Anda yakin ingin menghapus layanan '" + serviceName + "'? Penghapusan ini dapat berdampak pada data transaksi yang menggunakan layanan ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#cbd5e1',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#delete-form-' + serviceId).submit();
                }
            });
        });
    });
</script>
@endsection
