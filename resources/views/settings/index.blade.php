@extends('layouts.app')

@section('title', 'Pengaturan Pajak')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h3 class="fw-bold text-dark mb-0">Pengaturan Pajak</h3>
        <p class="text-muted">Konfigurasi PPN dinamis untuk transaksi laundry</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 col-12">
        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-sliders text-indigo me-2"></i>Parameter Pajak</span>
            </div>
            <div class="card-premium-body">
                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf
                    
                    <!-- PPN Toggle Switch -->
                    <div class="mb-4">
                        <label class="form-label fw-bold d-block">Status Pajak Pertambahan Nilai (PPN)</label>
                        <div class="form-check form-switch pt-1">
                            <input class="form-check-input" type="checkbox" role="switch" id="tax_enabled" name="tax_enabled" value="1" {{ $taxEnabled ? 'checked' : '' }} style="width: 2.8em; height: 1.5em; cursor: pointer;">
                            <label class="form-check-label ms-2 fw-semibold" style="cursor: pointer;" for="tax_enabled" id="taxStatusText">
                                {{ $taxEnabled ? 'PPN Aktif' : 'PPN Nonaktif' }}
                            </label>
                        </div>
                        <div class="form-text mt-2">Bila dinonaktifkan, semua transaksi baru akan dihitung dengan tarif PPN 0%.</div>
                    </div>

                    <!-- Tax Rate Input -->
                    <div class="mb-4" id="taxRateInputGroup" style="{{ $taxEnabled ? '' : 'opacity: 0.5; pointer-events: none;' }}">
                        <label for="tax_rate" class="form-label fw-bold">Tarif PPN (%)</label>
                        <div class="input-group">
                            <input type="number" step="0.01" min="0" max="100" class="form-control @error('tax_rate') is-invalid @enderror" id="tax_rate" name="tax_rate" value="{{ $taxRate }}" placeholder="Contoh: 11" required>
                            <span class="input-group-text fw-bold">%</span>
                        </div>
                        @error('tax_rate')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Nilai persentase PPN yang akan dibebankan ke subtotal transaksi.</div>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-4">
                        <button type="submit" class="btn btn-premium px-4">
                            <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 col-12">
        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-circle-info text-indigo me-2"></i>Informasi Pajak</span>
            </div>
            <div class="card-premium-body" style="font-size: 0.95rem;">
                <p>Pengaturan pajak di halaman ini bersifat <strong>dinamis</strong> dan akan langsung mempengaruhi:</p>
                <ul>
                    <li class="mb-2">Preview Nota Sementara pada halaman pembuatan transaksi baru oleh Operator.</li>
                    <li class="mb-2">Perhitungan PPN (pajak) saat Operator menyimpan transaksi baru.</li>
                </ul>
                <div class="alert alert-warning mb-0 border-0" style="background-color: rgba(245, 158, 11, 0.08); color: #b45309; border-radius: 8px;">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    <strong>Penting:</strong> Transaksi yang sudah tersimpan di database tidak akan terpengaruh jika tarif PPN diubah di kemudian hari. Sistem menyimpan nilai tarif pajak historis secara permanen pada setiap transaksi demi kepatuhan audit dan pelaporan keuangan.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#tax_enabled').on('change', function() {
            var isChecked = $(this).is(':checked');
            if (isChecked) {
                $('#taxStatusText').text('PPN Aktif');
                $('#taxRateInputGroup').css({
                    'opacity': '1',
                    'pointer-events': 'auto'
                });
            } else {
                $('#taxStatusText').text('PPN Nonaktif');
                $('#taxRateInputGroup').css({
                    'opacity': '0.5',
                    'pointer-events': 'none'
                });
            }
        });
    });
</script>
@endsection
