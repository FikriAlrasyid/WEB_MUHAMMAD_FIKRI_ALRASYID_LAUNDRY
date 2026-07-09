@extends('layouts.app')

@section('title', 'Manajemen Pengguna (Users)')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0">Manajemen Pengguna</h3>
                <p class="text-muted mb-0">Kelola akun pengguna (Admin & Operator)</p>
            </div>
            <a href="{{ route('users.create') }}" class="btn btn-premium">
                <i class="fa-solid fa-plus me-2"></i> Tambah User Baru
            </a>
        </div>

        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-user-shield me-2 text-indigo"></i>Daftar Pengguna</span>
            </div>
            <div class="card-premium-body">
                <div class="table-responsive">
                    <table class="table table-hover table-custom table-striped datatable align-middle w-100">
                        <thead>
                            <tr>
                                <th style="width: 80px;">No</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role / Hak Akses</th>
                                <th style="width: 180px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $index => $u)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $u->name }}</div>
                                        <small class="text-muted">ID: #{{ $u->id }}</small>
                                    </td>
                                    <td>{{ $u->email }}</td>
                                    <td>
                                        @if($u->role === 'admin')
                                            <span class="badge bg-indigo-subtle text-indigo border border-indigo-subtle rounded-pill px-3 py-2 text-uppercase fw-bold" style="color: #6366f1; background-color: rgba(99, 102, 241, 0.1); border-color: rgba(99, 102, 241, 0.2);">
                                                <i class="fa-solid fa-user-tie me-1"></i> Admin
                                            </span>
                                        @elseif($u->role === 'operator')
                                            <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-3 py-2 text-uppercase fw-bold" style="color: #0ea5e9; background-color: rgba(14, 165, 233, 0.1); border-color: rgba(14, 165, 233, 0.2);">
                                                <i class="fa-solid fa-headset me-1"></i> Operator
                                            </span>
                                        @elseif($u->role === 'pimpinan')
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-2 text-uppercase fw-bold" style="color: #f59e0b; background-color: rgba(245, 158, 11, 0.1); border-color: rgba(245, 158, 11, 0.2);">
                                                <i class="fa-solid fa-crown me-1"></i> Pimpinan
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($u->role !== 'pimpinan' || auth()->user()->role === 'pimpinan')
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('users.edit', $u->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                                </a>
                                                
                                                @if($u->id !== auth()->id())
                                                    <button type="button" class="btn btn-sm btn-outline-danger delete-btn" data-id="{{ $u->id }}" data-name="{{ $u->name }}" title="Hapus">
                                                        <i class="fa-solid fa-trash"></i> Hapus
                                                    </button>
                                                    
                                                    <form id="delete-form-{{ $u->id }}" action="{{ route('users.destroy', $u->id) }}" method="POST" class="d-none">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted italic" style="font-size: 0.85rem;">Terproteksi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $users->withQueryString()->links('pagination::bootstrap-5') }}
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
            var userId = $(this).data("id");
            var userName = $(this).data("name");
            
            Swal.fire({
                title: 'Hapus User',
                text: "Apakah Anda yakin ingin menghapus user '" + userName + "'?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#cbd5e1',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#delete-form-' + userId).submit();
                }
            });
        });
    });
</script>
@endsection
