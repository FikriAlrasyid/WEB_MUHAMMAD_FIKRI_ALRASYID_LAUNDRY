@extends('layouts.app')

@section('title', 'Edit Pengeluaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-12">
        <div class="mb-4">
            <a href="{{ route('expenses.index') }}" class="text-decoration-none text-muted">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Pengeluaran
            </a>
            <h3 class="fw-bold text-dark mt-2 mb-0">Edit Catatan Pengeluaran</h3>
            <p class="text-muted">Perbarui data pengeluaran operasional</p>
        </div>

        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-pen-to-square text-indigo me-2"></i>Formulir Edit Pengeluaran</span>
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

                <form action="{{ route('expenses.update', $expense->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="expense_category_id" class="form-label fw-semibold">Pilih Kategori <span class="text-danger">*</span></label>
                        <select class="form-select" id="expense_category_id" name="expense_category_id" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $expense->expense_category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Pengeluaran / Barang <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $expense->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label fw-semibold">Jumlah Pengeluaran (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control" id="amount" name="amount" value="{{ old('amount', $expense->amount) }}" min="0.01" required>
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label fw-semibold">Tanggal Pengeluaran <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $expense->date->format('Y-m-d')) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Keterangan Tambahan</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $expense->description) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('expenses.index') }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-premium px-4">Simpan Perubahan <i class="fa-solid fa-save ms-1"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
