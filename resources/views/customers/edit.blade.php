@extends('layouts.app')

@section('title', 'Edit Data Pelanggan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-12">
        <div class="mb-4">
            <a href="{{ route('customers.index') }}" class="text-decoration-none text-muted">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Pelanggan
            </a>
            <h3 class="fw-bold text-dark mt-2 mb-0">Edit Data Pelanggan</h3>
            <p class="text-muted">Perbarui data pelanggan: {{ $customer->name }}</p>
        </div>

        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-user-pen me-2 text-indigo"></i>Formulir Edit Pelanggan</span>
            </div>
            <div class="card-premium-body">
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $customer->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="address" class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" required>{{ old('address', $customer->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('customers.index') }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-premium px-4">Simpan Perubahan <i class="fa-solid fa-save ms-1"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
