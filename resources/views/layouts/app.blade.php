<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Informasi Laundry') - Laundry Supremacy</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome 6 Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">

    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #6366f1; /* Indigo */
            --primary-hover: #4f46e5;
            --secondary-color: #0f172a; /* Slate 900 */
            --bg-light: #f8fafc; /* Slate 50 */
            --sidebar-width: 260px;
            --font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-light);
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar-wrapper {
            min-height: 100vh;
            width: var(--sidebar-width);
            background-color: var(--secondary-color);
            transition: margin 0.25s ease-out;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
        }

        #sidebar-wrapper .sidebar-heading {
            padding: 1.5rem 1.2rem;
            color: #fff;
            font-weight: 800;
            font-size: 1.15rem;
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #sidebar-wrapper .list-group {
            width: var(--sidebar-width);
            padding: 1rem 0;
        }

        #sidebar-wrapper .list-group-item {
            background-color: transparent;
            color: #94a3b8; /* Slate 400 */
            border: none;
            padding: 0.8rem 1.5rem;
            font-size: 0.95rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s ease-in-out;
            border-left: 4px solid transparent;
        }

        #sidebar-wrapper .list-group-item:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.04);
            border-left-color: rgba(99, 102, 241, 0.5);
        }

        #sidebar-wrapper .list-group-item.active {
            color: #fff;
            background-color: rgba(99, 102, 241, 0.1);
            border-left-color: var(--primary-color);
            font-weight: 600;
        }

        #sidebar-wrapper .list-group-item i {
            width: 20px;
            text-align: center;
        }

        /* Page Content Wrapper */
        #page-content-wrapper {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            transition: margin 0.25s ease-out;
            display: flex;
            flex-direction: column;
        }

        /* Header Navbar */
        .navbar-custom {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.8rem 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .navbar-custom .navbar-brand-toggle {
            color: var(--secondary-color);
            font-size: 1.25rem;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .navbar-custom .navbar-brand-toggle:hover {
            transform: scale(1.1);
        }

        /* User profile & Badges */
        .user-badge {
            background-color: rgba(99, 102, 241, 0.1);
            color: var(--primary-color);
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Cards & Premium styling */
        .card-premium {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s, box-shadow 0.2s;
            background: #ffffff;
            margin-bottom: 1.5rem;
        }

        .card-premium-header {
            background: transparent;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.2rem 1.5rem;
            font-weight: 700;
            color: var(--secondary-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-premium-body {
            padding: 1.5rem;
        }

        /* Buttons custom */
        .btn-premium {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            font-weight: 600;
            padding: 0.5rem 1.2rem;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .btn-premium:hover {
            background-color: var(--primary-hover);
            color: #fff;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);
        }

        /* DataTables Custom Styles */
        .table-custom th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            border-bottom: 2px solid #e2e8f0;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        .table-custom td {
            vertical-align: middle;
            color: #334155;
            font-size: 0.9rem;
        }

        /* Responsive Sidebar */
        @media (max-width: 991.98px) {
            #sidebar-wrapper {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            #page-content-wrapper {
                margin-left: 0;
                width: 100%;
            }
            body.sb-sidenav-toggled #sidebar-wrapper {
                margin-left: 0;
            }
            body.sb-sidenav-toggled #page-content-wrapper {
                margin-left: var(--sidebar-width);
            }
        }
        @media (min-width: 992px) {
            body.sb-sidenav-toggled #sidebar-wrapper {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            body.sb-sidenav-toggled #page-content-wrapper {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
    @yield('styles')
</head>
<body class="sb-nav-fixed">

    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper">
            <div class="sidebar-heading">
                <i class="fa-solid fa-soap text-primary-color" style="color: var(--primary-color); font-size: 1.4rem;"></i>
                <span>Laundry Supremacy</span>
            </div>
            
            <div class="list-group list-group-flush">
                @php
                    $role = auth()->user()->role ?? '';
                    $route = request()->route() ? request()->route()->getName() : '';
                @endphp

                @if($role === 'admin')
                    <!-- ADMIN SIDEBAR -->
                    <div class="px-4 py-2 text-uppercase text-xs font-semibold text-muted" style="font-size: 0.75rem; letter-spacing: 0.5px;">Master Data</div>
                    
                    <a href="{{ route('customers.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'customers') ? 'active' : '' }}">
                        <i class="fa-solid fa-users"></i> Pelanggan
                    </a>
                    <a href="{{ route('users.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'users') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-gear"></i> Pengguna (User)
                    </a>
                    <a href="{{ route('services.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'services') ? 'active' : '' }}">
                        <i class="fa-solid fa-bell-concierge"></i> Layanan (Service)
                    </a>
                    <a href="{{ route('settings.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'settings') ? 'active' : '' }}">
                        <i class="fa-solid fa-sliders"></i> Pengaturan Pajak
                    </a>
                    <a href="{{ route('transactions.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'transactions') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                        <span>
                            <i class="fa-solid fa-file-invoice-dollar"></i> Transaksi Laundry
                        </span>
                        @php
                            $activeQueue = \App\Models\Transaction::whereDate('transaction_date', \Carbon\Carbon::today())->whereNotIn('order_status', ['picked_up', 'cancelled'])->count();
                        @endphp
                        @if($activeQueue > 0)
                            <span class="badge bg-warning text-dark rounded-pill" style="font-size: 0.75rem; padding: 0.25em 0.6em;">{{ $activeQueue }}</span>
                        @endif
                    </a>

                @elseif($role === 'operator')
                    <!-- OPERATOR SIDEBAR -->
                    <div class="px-4 py-2 text-uppercase text-xs font-semibold text-muted" style="font-size: 0.75rem; letter-spacing: 0.5px;">Operasional</div>
                    
                    <a href="{{ route('customers.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'customers') ? 'active' : '' }}">
                        <i class="fa-solid fa-users"></i> Daftar Pelanggan
                    </a>
                    <a href="{{ route('transactions.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'transactions') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                        <span>
                            <i class="fa-solid fa-file-invoice-dollar"></i> Transaksi & Antrean
                        </span>
                        @php
                            $activeQueue = \App\Models\Transaction::whereDate('transaction_date', \Carbon\Carbon::today())->whereNotIn('order_status', ['picked_up', 'cancelled'])->count();
                        @endphp
                        @if($activeQueue > 0)
                            <span class="badge bg-warning text-dark rounded-pill" style="font-size: 0.75rem; padding: 0.25em 0.6em;">{{ $activeQueue }}</span>
                        @endif
                    </a>

                @elseif($role === 'pimpinan')
                    <!-- PIMPINAN SIDEBAR -->
                    <div class="px-4 py-2 text-uppercase text-xs font-semibold text-muted" style="font-size: 0.75rem; letter-spacing: 0.5px;">Dashboard Pimpinan</div>
                    
                    <a href="{{ route('reports.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'reports') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-line"></i> Laporan Penjualan
                    </a>
                    <a href="{{ route('transactions.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'transactions') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-invoice-dollar"></i> Transaksi Laundry
                    </a>
                    <a href="{{ route('customers.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'customers') ? 'active' : '' }}">
                        <i class="fa-solid fa-users"></i> Data Pelanggan
                    </a>
                    <a href="{{ route('expenses.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'expenses') ? 'active' : '' }}">
                        <i class="fa-solid fa-wallet"></i> Pengeluaran Usaha
                    </a>
                    <a href="{{ route('activity-logs.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'activity-logs') ? 'active' : '' }}">
                        <i class="fa-solid fa-list-check"></i> Log Aktivitas Staf
                    </a>
                    <a href="{{ route('users.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'users') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-gear"></i> Kelola Staf (User)
                    </a>
                    <a href="{{ route('settings.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'settings') ? 'active' : '' }}">
                        <i class="fa-solid fa-sliders"></i> Pengaturan Pajak
                    </a>
                @endif

                <div class="px-4 py-2 text-uppercase text-xs font-semibold text-muted mt-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">Komunikasi</div>
                <a href="{{ route('messages.index') }}" class="list-group-item list-group-item-action {{ str_starts_with($route, 'messages') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                    <span>
                        <i class="fa-solid fa-comments"></i> Pesan
                    </span>
                    @php
                        $unreadCount = auth()->check() ? \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count() : 0;
                    @endphp
                    @if($unreadCount > 0)
                        <span class="badge bg-danger rounded-pill" style="font-size: 0.75rem; padding: 0.25em 0.6em;">{{ $unreadCount }}</span>
                    @endif
                </a>
                
                <hr class="mx-3 my-4" style="border-color: rgba(255,255,255,0.08);">
                
                <a href="#" class="list-group-item list-group-item-action logout-btn text-danger">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar (Logout)
                </a>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Topbar -->
            <nav class="navbar navbar-expand-lg navbar-custom">
                <div class="container-fluid">
                    <button class="btn navbar-brand-toggle d-lg-block" id="sidebarToggle">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    
                    <div class="ms-auto d-flex align-items-center gap-3">
                        <div class="d-flex flex-column text-end d-none d-md-block">
                            <span class="fw-semibold text-slate-800 text-dark" style="font-size: 0.9rem;">{{ auth()->user()->name ?? 'Guest' }}</span>
                            <span class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email ?? '' }}</span>
                        </div>
                        <span class="user-badge">{{ auth()->user()->role ?? '' }}</span>
                    </div>
                </div>
            </nav>

            <!-- Main Content Area -->
            <div class="container-fluid p-4" style="flex: 1;">
                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="py-3 bg-white text-center border-top mt-auto">
                <span class="text-muted" style="font-size: 0.85rem;">&copy; {{ date('Y') }} Laundry Supremacy. Ujikom Junior Web Programmer.</span>
            </footer>
        </div>
        <!-- /#page-content-wrapper -->
    </div>
    <!-- /#wrapper -->

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <!-- Bootstrap 5 Bundle JS (Includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        $(document).ready(function() {
            // Sidebar Toggle
            $("#sidebarToggle").click(function(e) {
                e.preventDefault();
                $("body").toggleClass("sb-sidenav-toggled");
            });

            // Initialize DataTables
            if ($('.datatable').length > 0) {
                $('.datatable').DataTable({
                    responsive: true,
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json',
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        paginate: {
                            first: "Pertama",
                            last: "Terakhir",
                            next: "Kanan",
                            previous: "Kiri"
                        }
                    }
                });
            }

            // Logout action with SweetAlert2
            $(".logout-btn").click(function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Keluar Sistem',
                    text: "Apakah Anda yakin ingin keluar?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#6366f1',
                    cancelButtonColor: '#cbd5e1',
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#logout-form').submit();
                    }
                });
            });

            // Success Flash Notification
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: "{{ session('success') }}",
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif

            // Error Flash Notification
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: "{{ session('error') }}",
                    timer: 3500,
                    showConfirmButton: true
                });
            @endif

            // Validation Errors
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    html: '{!! implode("<br>", $errors->all()) !!}',
                    showConfirmButton: true
                });
            @endif

            // Date Filter Validation Logic
            var startDates = document.querySelectorAll('input[name="start_date"]');
            var endDates = document.querySelectorAll('input[name="end_date"]');

            startDates.forEach(function(startInput, index) {
                var endInput = endDates[index];
                if (endInput) {
                    startInput.addEventListener('change', function() {
                        endInput.min = this.value;
                        if (endInput.value && endInput.value < this.value) {
                            endInput.value = this.value;
                        }
                    });
                    // trigger on load
                    if(startInput.value) {
                        endInput.min = startInput.value;
                    }
                }
            });

            // Prevent Double Form Submission globally
            $('form').on('submit', function(e) {
                var $form = $(this);
                if ($form.data('submitted') === true) {
                    e.preventDefault();
                    return false;
                }
                $form.data('submitted', true);
                
                var $btn = $form.find('button[type="submit"]');
                if($btn.length > 0) {
                    $btn.attr('disabled', true);
                    $btn.html('<i class="fa-solid fa-circle-notch fa-spin me-1"></i> Memproses...');
                }
            });
        });
    </script>

    @yield('scripts')
</body>
</html>
