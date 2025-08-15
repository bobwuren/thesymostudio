<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
      <link rel="stylesheet" href="{{ asset('css/admin-style.css') }}">

    {{-- On va mettre tout notre nouveau style ici --}}
    <style>
        /* Insérez ici tout le bloc CSS de l'Étape 5 */
        /* ---- GENERAL & LAYOUT ---- */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
body {
    background-color: #f4ecee;
    font-family: 'Poppins', sans-serif;
    color: rgb(203, 72, 72);
}
.admin-wrapper { display: flex;
    align-items: flex-start;
    position: relative;
 }
.sidebar {
    /* --- Dimensions et Apparence --- */
    width: 260px;
    background: black; /* J'ai remis blanc, mais vous pouvez mettre votre couleur */
    padding: 20px;
    box-shadow: 0 0 30px rgba(0,0,0,0.05);

    /* --- Positionnement FIXE --- */
    position: fixed;   /* On la fixe par rapport à la fenêtre */
    top: 0;            /* Collée en haut */
    left: 0;           /* Collée à gauche */
    height: 100vh;     /* Prend toute la hauteur de l'écran */
    z-index: 1000;     /* S'assure qu'elle est au-dessus du reste */

    /* --- Sécurité pour les menus longs --- */
    overflow-y: auto;  /* Ajoute une barre de scroll si le menu est trop haut */
}
.main-content {
    flex-grow: 1;
    padding: 20px 30px;
    margin-left: 260px;
}

/* ---- SIDEBAR ---- */
.sidebar-title { font-size: 1.5rem; font-weight: 600; margin-bottom: 2rem; }
.profile-card {
    display: flex;
    align-items: center;
    background: #b28787;
    border-radius: 10px;
    padding: 10px;
    margin-bottom: 2rem;
}
.profile-card img { border-radius: 50%; margin-right: 10px; }
.profile-info { display: flex; flex-direction: column; line-height: 1.2; }
.sidebar .nav-link {
    color: white;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 500;
}
.sidebar .nav-link.active, .sidebar .nav-link:hover {
    background-color: #eef2ff;
    color: #953434;
    background-color: transparent;

}

/* ---- TOP NAVBAR ---- */
.top-navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fff;
    padding: 10px 20px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    margin-bottom: 30px;
}
.page-title { margin: 0; font-weight: 600; font-size: 1.2rem; }
.navbar-right { display: flex; align-items: center; gap: 20px; }
.search-form { position: relative; }
.search-form i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa; }
.search-form input {
    border: 1px solid #eee;
    border-radius: 20px;
    padding: 8px 15px 8px 40px;
    background-color: #f9f9f9;
}
.nav-icons i { font-size: 1.2rem; cursor: pointer; }
.navbar-profile { display: flex; align-items: center; gap: 10px; }
.navbar-profile img { border-radius: 50%; }

/* ---- STAT CARDS ---- */
.stat-card {
    color: black;
    padding: 25px;
    border-radius: 15px;
    position: relative;
    overflow: hidden; /* Pour les cercles en fond */
    margin-bottom: 1rem;
}
.stat-card-purple { background: linear-gradient(45deg, #e54c4c, #f6abab); }
.stat-card-blue { background: linear-gradient(45deg, #e54c4c, #f6abab); }
.stat-card-orange { background: linear-gradient(45deg, #e54c4c, #f6abab); }
.stat-card h5 { font-weight: 300; }
.stat-card h2 { font-weight: 600; font-size: 2.2rem; margin: 5px 0; }
.stat-card p { opacity: 0.8; font-size: 0.9rem; margin: 0; }
.stat-card .card-icon {
    position: absolute;
    top: 20px;
    right: 25px;
    font-size: 1.5rem;
    opacity: 0.9;
}
/* Cercles décoratifs */
.stat-card::before, .stat-card::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    background-color: rgba(255,255,255,0.1);
}
.stat-card::before { width: 100px; height: 100px; top: -20px; right: -30px; }
.stat-card::after { width: 140px; height: 140px; bottom: -50px; right: 20px; }


/* ---- DATA TABLE ---- */
.data-table-card {
    border-radius: 10px;
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}
.data-table-card .card-header {
    background-color: #fff;
    border-bottom: 1px solid #f0f0f0;
    font-weight: 600;
    font-size: 1.1rem;
    padding: 15px 20px;
}
.table { border-collapse: separate; border-spacing: 0 5px; }
.table th { border: none; font-weight: 600; color: #9599; }
.table td { border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
.table tr:last-child td { border-bottom: none; }
.badge.status-pending {
    background-color: #e0f8e9;
    color: #11b74b;
    padding: 6px 12px;
    font-weight: 500;
}
.btn-custom {
    background-color: #933434; /* couleur rose foncé par exemple */
    color: #fff;
    border: none;
}

.btn-custom:hover {
    background-color: #c48787;
}

    </style>
</head>

        <body>

    <div class="admin-wrapper">

        {{-- ========================================================= --}}
        {{-- === LA STRUCTURE CORRECTE EST CI-DESSOUS === --}}
        {{-- ========================================================= --}}

        {{-- 1. LA SIDEBAR --}}
        {{-- On la met en premier et on la conditionne avec la variable $hide_sidebar --}}
        @if(!isset($hide_sidebar) || !$hide_sidebar)
            @include('admin.adminpartial.sidebar')
        @endif


        {{-- 2. LE CONTENU PRINCIPAL --}}
        {{-- C'est l'élément "frère" de la sidebar. Ils sont maintenant côte à côte. --}}
        <div class="main-content">

            {{-- La barre de navigation du haut --}}
            @include('admin.adminpartial.navbar')

            {{-- La zone où le contenu spécifique de chaque page sera inséré --}}
            <main>
                @yield('content')
            </main>

        </div>

    </div>

    <!-- Scripts JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

    <!-- Scripts JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</html>
