<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#3455db">
    <meta name="description" content="Partagez vos compétences et trouvez les personnes qui vous aideront à progresser.">
    <title>@yield('title', 'Compétences') · Partagez, apprenez, progressez</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #3455db; --primary-dark: #243aa4; --secondary: #7c3aed; --ink: #17203a; --muted: #667085; --surface: #fff; --page: #f6f8fc; --border: #e5e9f2; --shadow: 0 12px 30px rgba(28, 45, 100, .08); }
        * { box-sizing: border-box; }
        body { min-height: 100vh; display: flex; flex-direction: column; background: var(--page); color: var(--ink); font-family: 'Inter', sans-serif; font-size: .94rem; }
        main { flex: 1; }
        a { color: var(--primary); }
        .navbar { background: rgba(255,255,255,.82)!important; backdrop-filter: blur(16px); border-bottom: 1px solid rgba(229,233,242,.8); }
        .navbar-brand { color: var(--ink)!important; font-size: 1.28rem; font-weight: 800; letter-spacing: -.04em; }
        .brand-mark { display: inline-grid; place-items: center; width: 36px; height: 36px; margin-right: .45rem; border-radius: 12px; background: linear-gradient(135deg, var(--primary), var(--secondary)); color: #fff; box-shadow: 0 8px 16px rgba(52,85,219,.25); }
        .nav-link { color: #4b5876!important; font-weight: 600; border-radius: 10px; padding: .55rem .7rem!important; }
        .nav-link:hover, .nav-link:focus { color: var(--primary)!important; background: #eef2ff; }
        .profile-avatar { width: 38px; height: 38px; object-fit: cover; border: 2px solid #dce5ff; box-shadow: 0 3px 10px rgba(52,85,219,.15); }
        .btn { border-radius: 10px; font-weight: 700; padding: .62rem 1rem; transition: transform .2s ease, box-shadow .2s ease, background .2s ease; }
        .btn:hover { transform: translateY(-1px); }
        .btn-primary, .btn-success { border: 0; background: linear-gradient(135deg, var(--primary), var(--secondary)); box-shadow: 0 8px 16px rgba(52,85,219,.22); }
        .btn-primary:hover, .btn-success:hover { background: linear-gradient(135deg, var(--primary-dark), #6631cf); box-shadow: 0 10px 20px rgba(52,85,219,.3); }
        .btn-outline-primary { border-color: #cbd5ff; color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); }
        .card { border: 1px solid var(--border); border-radius: 18px; box-shadow: var(--shadow); background: var(--surface); }
        .card-hover { transition: transform .22s ease, box-shadow .22s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 18px 38px rgba(28,45,100,.13); }
        .card-header { padding: 1.15rem 1.25rem; background: transparent; border-bottom: 1px solid var(--border); }
        .form-control, .form-select { min-height: 46px; border: 1px solid #dce2ef; border-radius: 10px; color: var(--ink); }
        textarea.form-control { min-height: auto; }
        .form-control:focus, .form-select:focus { border-color: #8296ff; box-shadow: 0 0 0 .25rem rgba(52,85,219,.12); }
        .form-floating > label { color: var(--muted); }
        .badge { border-radius: 999px; padding: .48rem .7rem; font-weight: 700; }
        .badge-savoir, .badge-offre { color: #066b51; background: #d8f7eb; }
        .badge-besoin, .badge-demande { color: #6d36c6; background: #eee4ff; }
        .page-heading { margin-bottom: 1.75rem; }
        .page-heading h1 { margin-bottom: .4rem; font-size: clamp(1.7rem, 3vw, 2.35rem); font-weight: 800; letter-spacing: -.05em; }
        .page-heading p { margin: 0; color: var(--muted); }
        .section-title { font-size: 1.1rem; font-weight: 800; }
        .icon-orb { display: inline-grid; place-items: center; width: 44px; height: 44px; border-radius: 14px; background: #eef2ff; color: var(--primary); }
        .alert { border: 0; border-radius: 14px; box-shadow: var(--shadow); }
        .pagination { gap: .35rem; }
        .page-link { border: 0; border-radius: 9px!important; color: var(--primary); font-weight: 700; }
        .page-item.active .page-link { background: linear-gradient(135deg, var(--primary), var(--secondary)); }
        .footer { margin-top: 3rem; padding: 2.1rem 0; color: #78839c; background: #fff; border-top: 1px solid var(--border); }
        .footer a { color: #596783; text-decoration: none; }
        .footer a:hover { color: var(--primary); }
        .auth-shell { min-height: calc(100vh - 190px); display: grid; place-items: center; }
        .auth-card { overflow: hidden; max-width: 980px; }
        .auth-aside { padding: 3rem; color: #fff; background: linear-gradient(145deg, #233ba7, #7140d5); }
        .auth-aside .orb { display: grid; place-items: center; width: 64px; height: 64px; margin-bottom: 1.5rem; border-radius: 20px; background: rgba(255,255,255,.18); font-size: 1.7rem; }
        @media (max-width: 991.98px) { .navbar-collapse { padding: .75rem 0; } .nav-link { margin-top: .2rem; } }
        @media (max-width: 767.98px) { main.py-5 { padding-top: 2rem!important; padding-bottom: 2rem!important; } .page-heading { margin-bottom: 1.25rem; } .auth-aside { padding: 2rem; } }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('accueil') }}"><span class="brand-mark"><i class="fa-solid fa-handshake"></i></span>Compétences</a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Ouvrir le menu"><i class="fa-solid fa-bars"></i></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item"><a class="nav-link" href="{{ route('accueil') }}"><i class="fa-solid fa-house me-1"></i>Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('recherche') }}"><i class="fa-solid fa-magnifying-glass me-1"></i>Rechercher</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class="fa-solid fa-chart-line me-1"></i>Tableau de bord</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('annonces.index') }}"><i class="fa-solid fa-list me-1"></i>Mes annonces</a></li>
                        <li class="nav-item"><a class="btn btn-primary btn-sm ms-lg-2" href="{{ route('annonces.create') }}"><i class="fa-solid fa-plus me-1"></i>Publier</a></li>
                        <li class="nav-item dropdown ms-lg-2">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"><img src="{{ auth()->user()->photo_url }}" class="profile-avatar" alt="Photo de profil"> <span>{{ auth()->user()->prenom ?: auth()->user()->name }}</span></a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2">
                                <li><a class="dropdown-item py-2" href="{{ route('profil.edit') }}"><i class="fa-solid fa-user-pen me-2"></i>Mon profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><form method="POST" action="{{ route('logout') }}">@csrf <button type="submit" class="dropdown-item py-2 text-danger"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Déconnexion</button></form></li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Connexion</a></li>
                        <li class="nav-item"><a class="btn btn-primary btn-sm ms-lg-2" href="{{ route('register') }}">Créer un compte</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container pt-3">
        @if(session('success')) <div class="alert alert-success alert-dismissible fade show" role="alert"><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> @endif
        @if(session('error')) <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="fa-solid fa-circle-exclamation me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> @endif
        @if($errors->any()) <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="fa-solid fa-triangle-exclamation me-2"></i>Vérifiez les erreurs dans le formulaire.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> @endif
    </div>

    <main class="py-5"><div class="container">@yield('content')</div></main>

    <footer class="footer"><div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-2"><span>© {{ date('Y') }} Compétences · Partagez, apprenez, progressez.</span><div class="d-flex gap-3"><a href="{{ route('accueil') }}">Accueil</a><a href="{{ route('recherche') }}">Explorer</a></div></div></footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
