<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/adminlte.css') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

<div class="app-wrapper">

    <!-- HEADER -->
    <ul class="navbar-nav ms-auto">

    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">
            <i class="bi bi-person-circle"></i>
            {{ auth()->user()->name }}
        </a>

        <div class="dropdown-menu dropdown-menu-end">

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item">
                    Déconnexion
                </button>
            </form>

        </div>
    </li>

</ul>

    <!-- SIDEBAR -->
    <ul class="nav sidebar-menu flex-column">

    <!-- Dashboard -->
    <li class="nav-item">
        <a href="{{ route('dashboard') }}" class="nav-link">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>Dashboard</p>
        </a>
    </li>

    <!-- Utilisateurs -->
    <li class="nav-item">
        <a href="{{ route('users.index') }}" class="nav-link">
            <i class="nav-icon bi bi-people"></i>
            <p>Utilisateurs</p>
        </a>
    </li>

    <!-- Classes -->
    <li class="nav-item">
        <a href="{{ route('classes.index') }}" class="nav-link">
            <i class="nav-icon bi bi-building"></i>
            <p>Classes</p>
        </a>
    </li>

    <!-- Matières -->
    <li class="nav-item">
        <a href="{{ route('matieres.index') }}" class="nav-link">
            <i class="nav-icon bi bi-book"></i>
            <p>Matières</p>
        </a>
    </li>

    <!-- Présences -->
    <li class="nav-item">
        <a href="{{ route('presences.index') }}" class="nav-link">
            <i class="nav-icon bi bi-calendar-check"></i>
            <p>Présences</p>
        </a>
    </li>

</ul>

       <!-- MAIN CONTENT -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0">Dashboard</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                {{-- 🔥 CONTENU DYNAMIQUE ICI --}}
                @yield('content')

            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="app-footer text-center">
        <strong>
            © {{ date('Y') }} - Système de Gestion des Présences
        </strong>
    </footer>

</div>

<!-- SCRIPTS -->

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>



<!-- AdminLTE JS -->
<script src="{{ asset('assets/js/adminlte.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@stack('scripts')
<style>
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f4f6f9;
}

.dashboard-card {
    border-radius: 20px;
    padding: 25px;
    background: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.dashboard-card:hover {
    transform: translateY(-5px);
}

.stat-number {
    font-size: 35px;
    font-weight: 700;
}

.stat-title {
    color: #6c757d;
}
</style>

</body>
</html>
