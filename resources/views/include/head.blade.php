<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="OURCMS - Création de sites web modernes">

    <title>@yield('title', config('app.name', 'OURCMS'))</title>

    <!-- Favicon -->
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <style>
        :root {
            --primary-color: #0d6efd;
            --primary-hover: #0b5ed7;
            --secondary-color: #6c757d;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --transition-speed: 0.3s;
        }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f5f8fa;
            line-height: 1.6;
        }

        /* Navigation */
        .navbar {
            transition: all var(--transition-speed) ease;
        }

        .nav-link {
            position: relative;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: color var(--transition-speed) ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 1rem;
            width: 0;
            height: 2px;
            background-color: var(--primary-color);
            transition: width var(--transition-speed) ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: calc(100% - 2rem);
        }

        /* User dropdown spécifique */
        #userDropdown {
            position: relative;
        }

        #userDropdown .nav-link::after {
            left: 50%;
            transform: translateX(-50%);
            background-color: var(--primary-color);
        }

        #userDropdown .dropdown-menu {
            margin-top: 8px;
            border-top: 2px solid var(--primary-color);
            min-width: 240px;
        }

        .dropdown-toggle::after {
            display: none;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .nav-link::after {
                display: none;
            }

            #userDropdown .nav-link::after {
                display: block;
            }
        }

        /* Autres styles */
        .page-section {
            scroll-margin-top: 80px;
            padding: 80px 0;
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .article-card {
            transition: transform var(--transition-speed) ease, box-shadow var(--transition-speed) ease;
        }

        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        footer {
            background: linear-gradient(135deg, #1e2a3a 0%, #0d1b28 100%);
        }

        .footer-link {
            transition: all var(--transition-speed) ease;
        }

        .footer-link:hover {
            color: var(--primary-color) !important;
            transform: translateX(5px);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            transition: all var(--transition-speed) ease;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            transform: translateY(-2px);
        }


        .hover-underline::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 2px;
            bottom: -3px;
            left: 0;
            background-color: currentColor;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.3s ease;
        }

        .hover-underline:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }
        </style>

    @stack('styles')
</head>
