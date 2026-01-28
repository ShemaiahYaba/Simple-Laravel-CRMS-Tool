<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DO2-CRMS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        /* Pagination icon fixes */
        .pagination .page-link {
            transition: all 0.2s ease-in-out;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .pagination .page-link:hover {
            transform: translateY(-1px);
        }

        .pagination .page-link i {
            transition: transform 0.2s ease-in-out;
            font-size: 0.875rem;
        }

        .pagination .page-link:hover i {
            transform: scale(1.1);
        }

        /* Fix pagination button alignment */
        .pagination {
            justify-content: center;
            margin: 0;
        }

        .pagination .page-item {
            margin: 0 0.125rem;
        }

        /* Ensure proper spacing for forward/back buttons */
        .pagination .page-item:first-child .page-link,
        .pagination .page-item:last-child .page-link {
            padding: 0.5rem 0.75rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">DO2-CRMS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Customers</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Export
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('export.customers') }}"><i class="bi bi-file-earmark-excel me-2"></i>Customers (Excel)</a></li>
                            <li><a class="dropdown-item" href="{{ route('export.pain-points') }}"><i class="bi bi-file-earmark-excel me-2"></i>Pain Points (Excel)</a></li>
                            <li><a class="dropdown-item" href="{{ route('export.addresses') }}"><i class="bi bi-file-earmark-word me-2"></i>Addresses (Word)</a></li>
                        </ul>
                    </li>
                </ul>
                <a href="{{ route('customers.create') }}" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-plus-lg me-1"></i>New Customer
                </a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
