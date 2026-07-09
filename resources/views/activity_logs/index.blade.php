@extends('layouts.app')

@section('title', 'Log Aktivitas Audit')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h3 class="fw-bold text-dark mb-0">Log Aktivitas Sistem</h3>
        <p class="text-muted mb-0">Audit trail pelacakan aksi dan perubahan data oleh seluruh staf</p>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-6 fw-bold"><i class="fa-solid fa-filter text-indigo me-2"></i>Filter Log Audit</span>
            </div>
            <div class="card-premium-body">
                <form action="{{ route('activity-logs.index') }}" method="GET" class="row g-3">
                    <!-- Staf -->
                    <div class="col-md-4 col-12">
                        <label for="user_id" class="form-label fw-semibold">Pilih Staf</label>
                        <select class="form-select" id="user_id" name="user_id">
                            <option value="all">-- Semua Staf --</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ strtoupper($u->role) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tipe Aksi -->
                    <div class="col-md-4 col-6">
                        <label for="action" class="form-label fw-semibold">Tipe Aksi</label>
                        <select class="form-select" id="action" name="action">
                            <option value="all">-- Semua Aksi --</option>
                            <option value="login" {{ request('action') === 'login' ? 'selected' : '' }}>Login</option>
                            <option value="logout" {{ request('action') === 'logout' ? 'selected' : '' }}>Logout</option>
                            <option value="create" {{ request('action') === 'create' ? 'selected' : '' }}>Create (Tambah)</option>
                            <option value="update" {{ request('action') === 'update' ? 'selected' : '' }}>Update (Edit)</option>
                            <option value="delete" {{ request('action') === 'delete' ? 'selected' : '' }}>Delete (Hapus)</option>
                            <option value="payment" {{ request('action') === 'payment' ? 'selected' : '' }}>Payment (Pembayaran)</option>
                            <option value="status_change" {{ request('action') === 'status_change' ? 'selected' : '' }}>Status Change (Progres)</option>
                            <option value="settings_change" {{ request('action') === 'settings_change' ? 'selected' : '' }}>Settings Change (Pengaturan)</option>
                        </select>
                    </div>

                    <!-- Modul -->
                    <div class="col-md-4 col-6">
                        <label for="module" class="form-label fw-semibold">Modul Data</label>
                        <select class="form-select" id="module" name="module">
                            <option value="all">-- Semua Modul --</option>
                            <option value="auth" {{ request('module') === 'auth' ? 'selected' : '' }}>Autentikasi</option>
                            <option value="users" {{ request('module') === 'users' ? 'selected' : '' }}>Users</option>
                            <option value="customers" {{ request('module') === 'customers' ? 'selected' : '' }}>Customers</option>
                            <option value="services" {{ request('module') === 'services' ? 'selected' : '' }}>Services</option>
                            <option value="transactions" {{ request('module') === 'transactions' ? 'selected' : '' }}>Transactions</option>
                            <option value="settings" {{ request('module') === 'settings' ? 'selected' : '' }}>Settings</option>
                            <option value="expenses" {{ request('module') === 'expenses' ? 'selected' : '' }}>Expenses</option>
                            <option value="expense_categories" {{ request('module') === 'expense_categories' ? 'selected' : '' }}>Expense Categories</option>
                        </select>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                        <a href="{{ route('activity-logs.index') }}" class="btn btn-light px-3">Reset</a>
                        <button type="submit" class="btn btn-premium px-4">Terapkan Filter <i class="fa-solid fa-filter ms-1"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Logs List -->
<div class="row">
    <div class="col-12">
        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-list-check text-indigo me-2"></i>Catatan Audit Trail (Maksimal 200 log terbaru)</span>
            </div>
            <div class="card-premium-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0 datatable w-100">
                        <thead>
                            <tr>
                                <th>Tanggal & Waktu</th>
                                <th>Staf Pengguna</th>
                                <th>Aksi</th>
                                <th>Modul</th>
                                <th>Detail Catatan Audit</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($logs as $l)
                                <tr>
                                    <td><span class="fw-semibold text-dark">{{ $l->created_at->format('d M Y H:i:s') }} WIB</span></td>
                                    <td>
                                        @if ($l->user)
                                            <div class="fw-bold text-dark">{{ $l->user->name }}</div>
                                            <small class="badge bg-light text-dark border">{{ strtoupper($l->user->role) }}</small>
                                        @else
                                            <span class="text-muted">Sistem (Otomatis)</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($l->action === 'login')
                                            <span class="badge bg-success uppercase">Login</span>
                                        @elseif ($l->action === 'logout')
                                            <span class="badge bg-secondary uppercase">Logout</span>
                                        @elseif ($l->action === 'create')
                                            <span class="badge bg-primary uppercase">Create</span>
                                        @elseif ($l->action === 'update')
                                            <span class="badge bg-info text-dark uppercase">Update</span>
                                        @elseif ($l->action === 'delete')
                                            <span class="badge bg-danger uppercase">Delete</span>
                                        @elseif ($l->action === 'payment')
                                            <span class="badge bg-indigo uppercase">Payment</span>
                                        @elseif ($l->action === 'status_change')
                                            <span class="badge bg-warning text-dark uppercase">Status</span>
                                        @else
                                            <span class="badge bg-dark uppercase">{{ $l->action }}</span>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-light text-dark border text-uppercase">{{ $l->module }}</span></td>
                                    <td>
                                        <div class="text-dark">{{ $l->notes }}</div>
                                        @if ($l->record_id)
                                            <small class="text-muted">ID Referensi: #{{ $l->record_id }}</small>
                                        @endif
                                    </td>
                                    <td><small class="text-muted">{{ $l->ip_address ?? '-' }}</small></td>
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
