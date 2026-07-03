<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Inventory System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body {
            background-color: #f8fafc;
        }

        .navbar-brand {
            font-size: 1.3rem;
            letter-spacing: 0.5px;
        }

        .page-wrapper {
            min-height: calc(100vh - 70px);
        }

        .card {
            border-radius: 12px;
        }

        .page-title {
            font-weight: 700;
            color: #1e293b;
        }

        .footer {
            margin-top: 50px;
            padding: 15px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }

        .pagination {
            margin-bottom: 0;
        }

        .page-link {
            border-radius: 8px !important;
            margin: 0 3px;
            color: #0d6efd;
        }

        .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
            box-shadow: 0 2px 8px rgba(13,110,253,.3);
        }

        .nav-link.active {
            font-weight: 600;
            color: #fff !important;
            border-bottom: 2px solid #fff;
        }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">

    <div class="container">

        <a class="navbar-brand fw-bold"
           href="{{ route('dashboard') }}">

            📦 Material Inventory System

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">

                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">

                        Dashboard

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                       href="{{ route('categories.index') }}">

                        Categories

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link {{ request()->routeIs('materials.*') ? 'active' : '' }}"
                       href="{{ route('materials.index') }}">

                        Materials

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link {{ request()->routeIs('material-transactions.*') ? 'active' : '' }}"
                       href="{{ route('material-transactions.index') }}">

                        Transactions

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>

<div class="container page-wrapper mt-4">

    @if(session('success'))

        <div id="success-alert"
             class="alert alert-success alert-dismissible fade show shadow-sm"
             role="alert">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    @yield('content')

</div>

<div class="footer">

    Material Inventory System |
    Laravel 12 |
    Bootstrap 5

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

    setTimeout(function () {

        let alertBox = document.getElementById('success-alert');

        if (alertBox) {

            alertBox.classList.remove('show');

            setTimeout(function () {
                alertBox.remove();
            }, 500);

        }

    }, 1500);

</script>

</body>

</html>
