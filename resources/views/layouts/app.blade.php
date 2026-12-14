<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Buku Tamu Digital') - TU Teknik Perkapalan ITS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav">
    <div class="container-fluid px-3">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 me-auto"
           href="{{ route('home') }}">
            <img src="{{ asset('images/logo-its.png') }}"
                 alt="Logo ITS"
                 style="width: 65px; height: 65px; object-fit: contain;">
            <span>BUKU TAMU <span class="brand-light">ITS</span></span>
        </a>

        @if(session('staff_id'))
            <div class="d-flex align-items-center gap-3 text-white">
                <span class="small d-none d-md-inline">
                    {{ session('staff_name') }} · {{ ucfirst(session('staff_role')) }}
                </span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">Keluar</button>
                </form>
            </div>
        @endif
    </div>
</nav>
<main class="container py-4 py-lg-5">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @yield('content')
</main>
<footer class="footer py-4">
    <div class="container text-center small">TU Departemen Teknik Perkapalan · Institut Teknologi Sepuluh Nopember</div>
</footer>
</body>
</html>
