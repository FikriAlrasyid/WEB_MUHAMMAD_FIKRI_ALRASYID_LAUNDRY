@extends('layouts.app')

@section('title', 'Daftar Pelanggan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0">Daftar Pelanggan</h3>
                <p class="text-muted mb-0">
                    @if(auth()->user()->role === 'admin')
                        Kelola data pelanggan laundry
                    @else
                        Lihat daftar pelanggan aktif
                    @endif
                </p>
            </div>
            
            @if(in_array(auth()->user()->role, ['admin', 'operator']))
                <a href="{{ route('customers.create') }}" class="btn btn-premium">
                    <i class="fa-solid fa-plus me-2"></i> Tambah Pelanggan
                </a>
            @endif
        </div>

        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-users text-indigo me-2"></i>Data Pelanggan</span>
            </div>
            <div class="card-premium-body">
                <div class="table-responsive">
                    <table class="table table-hover table-custom table-striped datatable align-middle w-100">
                        <thead>
                            <tr>
                                <th style="width: 80px;">No</th>
                                <th>Nama Pelanggan</th>
                                <th>Nomor Telepon</th>
                                <th>Alamat</th>
                                <th>Terdaftar Pada</th>
                                @if(in_array(auth()->user()->role, ['admin', 'operator']))
                                    <th style="width: 180px;" class="text-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customers as $index => $c)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $c->name }}</div>
                                        <small class="text-muted">ID: #{{ $c->id }}</small>
                                    </td>
                                    <td>
                                        <a href="tel:{{ $c->phone }}" class="text-decoration-none">
                                            <i class="fa-solid fa-phone me-1 text-muted"></i> {{ $c->phone }}
                                        </a>
                                    </td>
                                    <td>{{ $c->address }}</td>
                                    <td>{{ $c->created_at->format('d M Y H:i') }}</td>
                                    @if(in_array(auth()->user()->role, ['admin', 'operator']))
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('customers.edit', $c->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                                </a>
                                                
                                                @if(auth()->user()->role === 'admin')
                                                    <button type="button" class="btn btn-sm btn-outline-danger delete-btn" data-id="{{ $c->id }}" data-name="{{ $c->name }}" title="Hapus">
                                                        <i class="fa-solid fa-trash"></i> Hapus
                                                    </button>
                                                    
                                                    <form id="delete-form-{{ $c->id }}" action="{{ route('customers.destroy', $c->id) }}" method="POST" class="d-none">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $customers->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@if(auth()->user()->role === 'admin')
<script>
    $(document).ready(function() {
        $(".delete-btn").click(function() {
            var customerId = $(this).data("id");
            var customerName = $(this).data("name");
            
            Swal.fire({
                title: 'Hapus Pelanggan',
                text: "Apakah Anda yakin ingin menghapus pelanggan '" + customerName + "' beserta seluruh riwayat transaksinya?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#cbd5e1',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#delete-form-' + customerId).submit();
                }
            });
        });
    });
</script>
@endif
@endsection
