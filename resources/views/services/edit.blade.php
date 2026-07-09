@extends('layouts.app')

@section('title', 'Edit Data Layanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-12">
        <div class="mb-4">
            <a href="{{ route('services.index') }}" class="text-decoration-none text-muted">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Layanan
            </a>
            <h3 class="fw-bold text-dark mt-2 mb-0">Edit Data Layanan</h3>
            <p class="text-muted">Perbarui data layanan: {{ $service->name }}</p>
        </div>

        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-bell-concierge me-2 text-indigo"></i>Formulir Edit Layanan</span>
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

                <form action="{{ route('services.update', $service->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Layanan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $service->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label fw-semibold">Harga per kg (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $service->price) }}" required>
                        </div>
                        @error('price')
                            <div class="text-danger mt-1 fs-xs">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 row">
                        <div class="col-md-6 col-12 mb-3 mb-md-0">
                            <label for="duration_value" class="form-label fw-semibold">Estimasi Durasi Kerja <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('duration_value') is-invalid @enderror" id="duration_value" name="duration_value" value="{{ old('duration_value', $service->duration_value) }}" min="1" required>
                            @error('duration_value')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 col-12">
                            <label for="duration_unit" class="form-label fw-semibold">Satuan Durasi <span class="text-danger">*</span></label>
                            <select class="form-select @error('duration_unit') is-invalid @enderror" id="duration_unit" name="duration_unit" required>
                                <option value="days" {{ old('duration_unit', $service->duration_unit) === 'days' ? 'selected' : '' }}>Hari</option>
                                <option value="hours" {{ old('duration_unit', $service->duration_unit) === 'hours' ? 'selected' : '' }}>Jam</option>
                            </select>
                            @error('duration_unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Deskripsi Layanan</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $service->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('services.index') }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-premium px-4">Simpan Perubahan <i class="fa-solid fa-save ms-1"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
