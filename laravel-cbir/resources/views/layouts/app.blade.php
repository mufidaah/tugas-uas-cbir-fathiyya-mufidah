<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CBIR Gambar')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --laut-gelap: #023e8a;
            --laut: #0077b6;
            --laut-terang: #00b4d8;
            --laut-muda: #caf0f8;
            --laut-bg: #eaf6fb;

            --bs-primary: #0077b6;
            --bs-primary-rgb: 0, 119, 182;
            --bs-link-color: #0077b6;
        }

        body {
            background: linear-gradient(180deg, var(--laut-bg) 0%, #f7fcfe 100%);
            background-attachment: fixed;
            min-height: 100vh;
        }

        .navbar.bg-primary {
            background: linear-gradient(90deg, var(--laut-gelap), var(--laut) 55%, var(--laut-terang)) !important;
            box-shadow: 0 2px 8px rgba(2, 62, 138, 0.25);
        }

        .btn-primary {
            --bs-btn-bg: var(--laut);
            --bs-btn-border-color: var(--laut);
            --bs-btn-hover-bg: var(--laut-gelap);
            --bs-btn-hover-border-color: var(--laut-gelap);
            --bs-btn-active-bg: var(--laut-gelap);
            --bs-btn-active-border-color: var(--laut-gelap);
        }

        .btn-success {
            --bs-btn-bg: #0a9bb0;
            --bs-btn-border-color: #0a9bb0;
            --bs-btn-hover-bg: #087c8d;
            --bs-btn-hover-border-color: #087c8d;
            --bs-btn-active-bg: #087c8d;
            --bs-btn-active-border-color: #087c8d;
        }

        .table {
            --bs-table-bg: #e6f5fb;
            --bs-table-striped-bg: #d2ecf6;
            --bs-table-border-color: #9bd8ea;
        }

        .table-primary {
            --bs-table-bg: #b8e6f3;
            --bs-table-border-color: #8ccfe4;
            --bs-table-color: #023e8a;
        }

        .card {
            background-color: #f4fbfe;
            border: 1px solid #bfe3f0;
            box-shadow: 0 2px 8px rgba(0, 119, 182, 0.08);
        }

        h3 {
            color: var(--laut-gelap);
        }

        .badge.bg-primary {
            background-color: var(--laut) !important;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('images.index') }}">CBIR Gambar</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('images.index') }}">Daftar Gambar</a>
                <a class="nav-link" href="{{ route('images.create') }}">Tambah Gambar</a>
                <a class="nav-link" href="{{ route('images.search.form') }}">Cari Gambar</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>