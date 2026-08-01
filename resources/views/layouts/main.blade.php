<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion Élèves')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #343a40;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
        }
        .menu a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }
        .menu a:hover {
            background: #495057;
        }
        .menu a.active {
            background: #0d6efd;
        }
        .sidebar .brand {
            padding: 20px;
            text-align: center;
            color: white;
            border-bottom: 1px solid #495057;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand">
            <h4>Gestion Élèves</h4>
        </div>
        <div class="menu">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa fa-home"></i> Accueil
            </a>
            <a href="{{ route('eleves.index') }}" class="{{ request()->routeIs('eleves.*') ? 'active' : '' }}">
                <i class="fa fa-user-graduate"></i> Élèves
            </a>
            <a href="#">
                <i class="fa fa-gear"></i> Paramètres
            </a>
            <a href="{{ route('logout') }}">
                <i class="fa fa-right-from-bracket"></i> Déconnexion
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="content">
        <nav class="navbar navbar-light bg-light shadow-sm mb-4">
            <span>
                <i class="fa fa-user"></i> Bienvenue : {{ session('nom') }}
            </span>
        </nav>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>