@extends('layouts.app')

@section('title', 'Buat Transaksi Baru')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <a href="{{ route('transactions.index') }}" class="text-decoration-none text-muted">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Transaksi
        </a>
        <h3 class="fw-bold text-dark mt-2 mb-0">Buat Transaksi Baru</h3>
        <p class="text-muted">Catat transaksi laundry masuk untuk pelanggan</p>
    </div>
</div>

<div class="row">
    <!-- Form Inputs (Left Side) -->
    <div class="col-lg-7 col-12">
        <div class="card card-premium">
            <div class="card-premium-header">
                <span class="fs-5 fw-bold"><i class="fa-solid fa-calculator text-indigo me-2"></i>Rincian Laundry</span>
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

                <form action="{{ route('transactions.store') }}" method="POST" id="transactionForm">
                    @csrf

                    <!-- Customer Select -->
                    <div class="mb-3">
                        <label for="customer_id" class="form-label fw-semibold">Pilih Pelanggan <span class="text-danger">*</span></label>
                        <select class="form-select @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" required>
                            <option value="" disabled selected>-- Pilih Pelanggan --</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" data-name="{{ $c->name }}" data-phone="{{ $c->phone }}">{{ $c->name }} ({{ $c->phone }})</option>
                            @endforeach
                        </select>
                        <div class="form-text">Pelanggan tidak ada? Anda dapat mendaftarkannya terlebih dahulu pada menu Pelanggan.</div>
                        @error('customer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Dynamic Services -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Layanan & Berat Pakaian (Qty) <span class="text-danger">*</span></label>
                        <div id="services-container">
                            <div class="service-row d-flex gap-2 mb-2 align-items-center">
                                <select class="form-select service-select" name="services[0][id]" required>
                                    <option value="" disabled selected>-- Pilih Layanan --</option>
                                    @foreach($services as $s)
                                        <option value="{{ $s->id }}" 
                                                data-name="{{ $s->name }}" 
                                                data-price="{{ $s->price }}"
                                                data-duration-value="{{ $s->duration_value }}"
                                                data-duration-unit="{{ $s->duration_unit }}">
                                            {{ $s->name }} - Rp {{ number_format($s->price, 0, ',', '.') }}/kg
                                        </option>
                                    @endforeach
                                </select>
                                <div class="input-group" style="width: 150px;">
                                    <input type="number" step="0.01" min="0.01" class="form-control service-qty" name="services[0][qty]" placeholder="Qty" required>
                                    <span class="input-group-text">kg</span>
                                </div>
                                <button type="button" class="btn btn-outline-danger btn-remove-service" disabled><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-1 fw-bold" id="add-service-btn">
                            <i class="fa-solid fa-plus me-1"></i> Tambah Layanan
                        </button>
                    </div>

                    <!-- Payment Type Select -->
                    <div class="mb-3">
                        <label for="payment_type" class="form-label fw-semibold">Jenis Pembayaran <span class="text-danger">*</span></label>
                        <select class="form-select @error('payment_type') is-invalid @enderror" id="payment_type" name="payment_type" required>
                            <option value="postpaid" selected>Postpaid (Bayar saat Pengambilan)</option>
                            <option value="prepaid">Prepaid (Bayar di Awal / DP)</option>
                        </select>
                        @error('payment_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Prepaid fields (DP / Full Pay) -->
                    <div id="prepaidFields" class="d-none bg-light p-3 rounded mb-3 border">
                        <div class="row">
                            <div class="col-md-6 col-12 mb-3 mb-md-0">
                                <label for="amount_paid" class="form-label fw-semibold">Nominal Bayar (Rp) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" id="amount_paid" name="amount_paid" value="0" min="0">
                            </div>
                            <div class="col-md-6 col-12">
                                <label for="payment_method" class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                                <select class="form-select" id="payment_method" name="payment_method">
                                    <option value="Cash" selected>Cash</option>
                                    <option value="Transfer">Transfer</option>
                                    <option value="QRIS">QRIS</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Estimated finish time -->
                    <div class="mb-3">
                        <label for="estimated_finish_time" class="form-label fw-semibold">Estimasi Selesai <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control @error('estimated_finish_time') is-invalid @enderror" id="estimated_finish_time" name="estimated_finish_time" required
                               min="{{ now()->format('Y-m-d\TH:i') }}">
                        <div class="form-text"><i class="fa-solid fa-circle-info me-1"></i>Estimasi selesai tidak boleh sebelum tanggal & waktu transaksi dibuat.</div>
                        @error('estimated_finish_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="mb-4">
                        <label for="notes" class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2" placeholder="Contoh: Pisahkan baju luntur, cuci bersih noda minyak"></textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Hidden Inputs for Server-side check if needed -->
                    <input type="hidden" name="hidden_subtotal" id="hidden_subtotal">
                    <input type="hidden" name="hidden_tax" id="hidden_tax">
                    <input type="hidden" name="hidden_grand_total" id="hidden_grand_total">

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <a href="{{ route('transactions.index') }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-premium px-4" id="submitBtn">Simpan Transaksi <i class="fa-solid fa-save ms-1"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Invoice Receipt Preview (Right Side) -->
    <div class="col-lg-5 col-12">
        <div class="card border-0 shadow-sm bg-white" style="border-radius: 12px; background: linear-gradient(to bottom, #ffffff, #f8fafc);">
            <div class="card-body p-4" style="border: 2px dashed #e2e8f0; border-radius: 12px;">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-soap text-indigo fs-2 mb-2" style="color: var(--primary-color);"></i>
                    <h5 class="fw-bold mb-0">Rincian Nota Sementara</h5>
                    <p class="text-muted mb-0" style="font-size: 0.8rem;">Laundry Supremacy</p>
                </div>
                
                <hr style="border-top: 2px dashed #cbd5e1;">
                
                <!-- Invoice Metadata -->
                <div class="row g-2 mb-4" style="font-size: 0.85rem;">
                    <div class="col-6">
                        <span class="text-muted">Pelanggan:</span>
                        <div class="fw-bold text-dark" id="invoiceCustomer">-</div>
                    </div>
                    <div class="col-6 text-end">
                        <span class="text-muted">Tanggal Masuk:</span>
                        <div class="fw-semibold text-dark">{{ date('d M Y H:i') }} WIB</div>
                    </div>
                    <div class="col-12 mt-2">
                        <span class="text-muted">Telepon:</span>
                        <div id="invoicePhone" class="text-dark">-</div>
                    </div>
                </div>

                <hr style="border-top: 1px dashed #e2e8f0;">

                <!-- Items breakdown -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Layanan dipilih:</span>
                        <span class="fw-bold text-dark" id="invoiceServiceName">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tarif Layanan:</span>
                        <span class="fw-semibold text-dark" id="invoiceServicePrice">Rp 0 / kg</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Berat (Qty):</span>
                        <span class="fw-bold text-dark" id="invoiceQty">0 kg</span>
                    </div>
                </div>

                <hr style="border-top: 1px dashed #e2e8f0;">

                <!-- Computational breakdown -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2" style="font-size: 0.9rem;">
                        <span class="text-muted">Subtotal:</span>
                        <span class="fw-semibold text-dark" id="invoiceSubtotal">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size: 0.9rem;">
                        <span class="text-muted">Pajak (<span id="taxRateLabel">{{ $taxRate }}</span>%):</span>
                        <span class="fw-semibold text-dark" id="invoiceTax">Rp 0</span>
                    </div>
                    <hr style="border-top: 1px solid #e2e8f0;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark fs-5">Grand Total:</span>
                        <span class="fw-extrabold text-indigo fs-4" style="color: var(--primary-color); font-weight: 800;" id="invoiceGrandTotal">Rp 0</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2 text-danger" id="rowRemaining" style="font-size: 0.9rem; display: none !important;">
                        <span>Sisa Tagihan:</span>
                        <span class="fw-bold" id="invoiceRemaining">Rp 0</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-success" id="rowOverpayment" style="font-size: 0.9rem; display: none !important;">
                        <span>Kelebihan Bayar (Kembalian):</span>
                        <span class="fw-bold" id="invoiceOverpayment">Rp 0</span>
                    </div>
                </div>

                <div class="bg-light p-3 text-center rounded border" style="font-size: 0.8rem; border-style: dotted !important;">
                    <i class="fa-solid fa-circle-info text-info me-1"></i> Data di atas terhitung secara live sesuai dengan input di sebelah kiri.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        var serviceIndex = 1;
        
        // Add service row
        $('#add-service-btn').click(function() {
            var newRow = $('.service-row:first').clone();
            newRow.find('select').attr('name', 'services[' + serviceIndex + '][id]').val('');
            newRow.find('input').attr('name', 'services[' + serviceIndex + '][qty]').val('');
            newRow.find('.btn-remove-service').prop('disabled', false);
            $('#services-container').append(newRow);
            serviceIndex++;
        });

        // Remove service row
        $(document).on('click', '.btn-remove-service', function() {
            $(this).closest('.service-row').remove();
            calculateInvoice();
        });

        $(document).on('change', '.service-select', function() {
            calculateInvoice();
        });
        
        $(document).on('input', '.service-qty', function() {
            calculateInvoice();
        });

        // Other bindings
        $('#payment_type').on('change', function() {
            if ($(this).val() === 'prepaid') {
                $('#prepaidFields').removeClass('d-none');
            } else {
                $('#prepaidFields').addClass('d-none');
                $('#amount_paid').val(0);
            }
            calculateInvoice();
        });
        
        $('#customer_id').on('change', calculateInvoice);
        $('#amount_paid').on('input', calculateInvoice);
        
        $('#estimated_finish_time').on('input change', function() {
            $(this).data('manually-touched', true);
            var minVal = $(this).attr('min');
            if (minVal && $(this).val() < minVal) {
                $(this).val(minVal);
                $(this).addClass('is-invalid');
                if (!$(this).next('.invalid-feedback').length) {
                    $(this).after('<div class="invalid-feedback d-block">Estimasi selesai tidak boleh sebelum tanggal transaksi dibuat!</div>');
                }
                setTimeout(function() {
                    $('#estimated_finish_time').removeClass('is-invalid').next('.invalid-feedback').remove();
                }, 3000);
            }
        });

        // Format helper to IDR currency
        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(number);
        }

        function calculateInvoice() {
            var selectedCustomer = $('#customer_id').find('option:selected');
            var paymentType = $('#payment_type').val();
            var paidAmount = parseFloat($('#amount_paid').val()) || 0;

            if (selectedCustomer.val()) {
                $('#invoiceCustomer').text(selectedCustomer.data('name'));
                $('#invoicePhone').text(selectedCustomer.data('phone'));
            } else {
                $('#invoiceCustomer').text('-');
                $('#invoicePhone').text('-');
            }

            var subtotal = 0;
            var totalQty = 0;
            var maxDurationHours = 0;
            var hasSelected = false;

            $('.service-row').each(function() {
                var select = $(this).find('.service-select option:selected');
                var qty = parseFloat($(this).find('.service-qty').val()) || 0;
                
                if (select.val()) {
                    hasSelected = true;
                    var price = parseFloat(select.data('price')) || 0;
                    subtotal += price * qty;
                    totalQty += qty;
                    
                    var durationVal = parseInt(select.data('duration-value')) || 2;
                    var durationUnit = select.data('duration-unit') || 'days';
                    var hours = durationUnit === 'days' ? durationVal * 24 : durationVal;
                    if (hours > maxDurationHours) {
                        maxDurationHours = hours;
                    }
                }
            });

            if (hasSelected) {
                $('#invoiceServiceName').text('Multi-Layanan');
                $('#invoiceServicePrice').text('-');
                $('#invoiceQty').text(totalQty.toFixed(2) + ' kg');

                var taxEnabled = {{ $taxEnabled ? 'true' : 'false' }};
                var taxRate = {{ $taxRate }};
                var tax = taxEnabled ? (taxRate / 100) * subtotal : 0;
                var grandTotal = subtotal + tax;

                $('#invoiceSubtotal').text(formatRupiah(subtotal));
                $('#invoiceTax').text(formatRupiah(tax));
                $('#invoiceGrandTotal').text(formatRupiah(grandTotal));

                if (paymentType === 'prepaid') {
                    if (paidAmount >= grandTotal) {
                        $('#rowOverpayment').attr('style', 'display: flex !important;');
                        $('#rowRemaining').attr('style', 'display: none !important;');
                        $('#invoiceOverpayment').text(formatRupiah(paidAmount - grandTotal));
                    } else {
                        $('#rowRemaining').attr('style', 'display: flex !important;');
                        $('#rowOverpayment').attr('style', 'display: none !important;');
                        $('#invoiceRemaining').text(formatRupiah(grandTotal - paidAmount));
                    }
                } else {
                    $('#rowRemaining').attr('style', 'display: none !important;');
                    $('#rowOverpayment').attr('style', 'display: none !important;');
                }

                // Update estimated finish time
                if (!$('#estimated_finish_time').data('manually-touched')) {
                    var now = new Date();
                    now.setHours(now.getHours() + maxDurationHours);
                    var year = now.getFullYear();
                    var month = String(now.getMonth() + 1).padStart(2, '0');
                    var day = String(now.getDate()).padStart(2, '0');
                    var hoursStr = String(now.getHours()).padStart(2, '0');
                    var minutes = String(now.getMinutes()).padStart(2, '0');
                    
                    var formattedDate = year + '-' + month + '-' + day + 'T' + hoursStr + ':' + minutes;
                    $('#estimated_finish_time').val(formattedDate);
                }
            } else {
                $('#invoiceServiceName').text('-');
                $('#invoiceServicePrice').text('Rp 0 / kg');
                $('#invoiceQty').text('0 kg');
                $('#invoiceSubtotal').text('Rp 0');
                $('#invoiceTax').text('Rp 0');
                $('#invoiceGrandTotal').text('Rp 0');
                
                $('#rowRemaining').attr('style', 'display: none !important;');
                $('#rowOverpayment').attr('style', 'display: none !important;');
            }
        }
    });
</script>
@endsection
