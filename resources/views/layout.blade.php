<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa Kendaraan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f3f4f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Sidebar Styling */
        .sidebar {
            min-height: 100vh;
            background-color: #ffffff;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            z-index: 10;
        }

        .sidebar-brand {
            font-size: 1.2rem;
            font-weight: 800;
            color: #4e73df;
            padding: 1.5rem 1rem;
            text-align: center;
            letter-spacing: 1px;
        }

        .nav-link {
            color: #6c757d;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 0 10px 5px 10px;
            transition: all 0.3s;
        }

        .nav-link:hover {
            background-color: #eaecf4;
            color: #4e73df;
        }

        .nav-link.active {
            background-color: #4e73df;
            color: #fff;
            box-shadow: 0 4px 6px rgba(78, 115, 223, 0.25);
        }

        .nav-header {
            font-size: 0.75rem;
            color: #b7b9cc;
            font-weight: 800;
            text-transform: uppercase;
            padding: 10px 20px;
            margin-top: 10px;
        }

        /* Content Area */
        .content-area {
            padding: 30px;
        }

        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            background: #fff;
        }

        /* Table Styling */
        .table-custom thead {
            background-color: #4e73df;
            color: white;
        }

        .table-custom th {
            font-weight: 600;
            border: none;
            padding: 12px;
        }

        .table-custom td {
            padding: 12px;
            vertical-align: middle;
            border-color: #e3e6f0;
        }

        /* Form Elements */
        .form-control:focus,
        .form-select:focus {
            border-color: #bac8f3;
            box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
        }

        .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
        }

        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2653d4;
        }

        /* Hilangkan margin default pada pagination agar sejajar dengan teks */
        .pagination {
            margin-bottom: 0 !important;
        }
    </style>
</head>

<body>

    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-md-2 sidebar d-none d-md-block">

                <div class="sidebar-brand">
                    {{-- INFO USER LOGIN --}}
                    <div class="text-center py-3 border-bottom mb-2">
                        <div class="bg-light text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="small text-muted">Halo, Admin</div>
                        <div class="fw-bold text-dark">{{ Auth::user()->name ?? 'User' }}</div>
                    </div>
                    <i class="fas fa-car-side me-2"></i> RENTAL APP
                </div>
                <nav class="nav flex-column mt-2">
                    <div class="nav-header">Dashboard</div>
                    <a class="nav-link" href="#">
                        <i class="fas fa-fw fa-tachometer-alt me-2"></i> Dashboard
                    </a>

                    <div class="nav-header">Transaksi</div>
                    <a class="nav-link {{ request()->routeIs('transactions.create') ? 'active' : '' }}" href="{{ route('transactions.create') }}">
                        <i class="fas fa-fw fa-plus-circle me-2"></i> Tambah Data
                    </a>
                    <a class="nav-link {{ request()->routeIs('transactions.index') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                        <i class="fas fa-fw fa-list me-2"></i> List Transaksi
                    </a>
                    <!-- <a class="nav-link" href="#">
                        <i class="fas fa-fw fa-chart-line me-2"></i> Rekapitulasi
                    </a> -->
                </nav>
                {{-- TOMBOL LOGOUT --}}
                <div class="mt-auto p-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 btn-sm fw-bold">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-10 content-area">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @yield('content')
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @stack('scripts')
</body>

</html>