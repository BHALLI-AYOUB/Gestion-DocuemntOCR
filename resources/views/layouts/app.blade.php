<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<!-- Dans votre fichier blade, avant la fermeture du </body> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Dans votre layout principal (app.blade.php ou similar) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon & Titre de la page -->
    <link rel="icon" href="{{ asset('https://alfsahel.com/front/img/logo.png') }}" type="image/x-icon">
    <title>Alf Sahel-Gestion Documents</title>
    
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:300,400,500,600,700" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Scripts Laravel Vite -->
    @vite(['resources/sass/app.scss', 'resources/css/app.css', 'resources/js/app.js'])
    @stack('vite')

    <!-- 🌱 Enhanced Ecological Theme Design -->
    <style>
        :root {
            --primary-green: #1B5E20;
            --secondary-green: #2E7D32;
            --accent-green: #4CAF50;
            --light-green: #E8F5E8;
            --forest-green: #0D4A12;
            --sage-green: #66BB6A;
            --mint-green: #A5D6A7;
            --pure-white: #FFFFFF;
            --off-white: #F8F9FA;
            --eco-beige: #F5F5DC;
            --text-dark: #1B5E20;
            --text-light: #2E7D32;
            --shadow: 0 4px 15px rgba(27, 94, 32, 0.15);
            --shadow-hover: 0 8px 25px rgba(27, 94, 32, 0.25);
            --gradient-eco: linear-gradient(135deg, #1B5E20 0%, #2E7D32 50%, #4CAF50 100%);
        }

        /* 🌿 Ecological background with nature pattern */
        body {
             color: #FFFFFF !important;
            background-attachment: fixed;
            min-height: 100vh;
            margin: 0;
            font-family: 'Nunito', sans-serif;
            color: var(--text-dark);
            position: relative;
        }

        /* 🍃 Subtle leaf pattern overlay */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="leaves" width="50" height="50" patternUnits="userSpaceOnUse"><path d="M25 10 Q35 15 25 25 Q15 15 25 10" fill="%23E8F5E8" opacity="0.3"/><path d="M75 35 Q85 40 75 50 Q65 40 75 35" fill="%23A5D6A7" opacity="0.2"/></pattern></defs><rect width="100%" height="100%" fill="url(%23leaves)"/></svg>') repeat;
            opacity: 0.4;
            z-index: -1;
        }

        /* 🌲 Enhanced Ecological Navbar */
        .navbar {
            background: var(--gradient-eco) !important;
            box-shadow: var(--shadow);
            height: 85px;
            padding: 0;
            border-bottom: 4px solid var(--sage-green);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .navbar .container-fluid {
            height: 100%;
            padding: 0 20px;
        }

        /* 🎯 New Navbar Layout - Three Sections */
        .navbar-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            height: 100%;
            position: relative;
        }

        /* 🔘 Left Section: Menu Button */
        .navbar-left {
            display: flex;
            align-items: center;
            flex: 1;
            justify-content: flex-start;
        }

        .menu-toggle-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            color: var(--pure-white);
            font-size: 18px;
        }

        .menu-toggle-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        /* 🎯 Center Section: App Title */
        .navbar-center {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--pure-white);
            font-size: 1.8rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
            white-space: nowrap;
        }

        .navbar-center i {
            font-size: 1.5rem;
            color: var(--mint-green);
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }

        /* 🎯 Right Section: User Profile */
        .navbar-right {
            display: flex;
            align-items: center;
            flex: 1;
            justify-content: flex-end;
        }

        /* 👤 Enhanced User Profile Section */
        .user-profile {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50px;
            padding: 8px 20px;
            backdrop-filter: blur(15px);
            border: 2px solid rgba(255, 255, 255, 0.25);
            transition: all 0.3s ease;
            text-decoration: none;
            color: var(--pure-white);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-profile:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            color: var(--pure-white);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid var(--pure-white);
            background: var(--sage-green);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pure-white);
            font-size: 16px;
        }

        /* 🔐 Enhanced Login Link */
        .login-link {
            color: var(--pure-white) !important;
            text-decoration: none;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 30px;
            border: 2px solid var(--pure-white);
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .login-link:hover {
            background: var(--pure-white);
            color: var(--primary-green) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        /* 🎨 Enhanced Ecological Offcanvas */
        .offcanvas {
            background: linear-gradient(180deg, var(--pure-white) 0%, var(--light-green) 50%, var(--mint-green) 100%);
            border-right: 4px solid var(--accent-green);
            box-shadow: var(--shadow-hover);
            width: 320px;
        }

        .offcanvas-header {
            background: var(--gradient-eco);
            color: var(--pure-white);
            border-bottom: 3px solid var(--sage-green);
            padding: 25px;
            position: relative;
            overflow: hidden;
        }

        .offcanvas-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path d="M10 10 Q20 15 10 25 Q0 15 10 10" fill="%23FFFFFF" opacity="0.1"/><path d="M90 80 Q100 85 90 95 Q80 85 90 80" fill="%23FFFFFF" opacity="0.1"/></svg>') repeat;
            opacity: 0.3;
            z-index: 0;
        }

        /* 🌟 Enhanced Offcanvas Title with Logo */
        .offcanvas-title {
            position: relative;
            z-index: 1;
            font-size: 1.4rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .offcanvas-logo {
            height: 50px;
            width: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            padding: 6px;
            transition: all 0.4s ease;
            backdrop-filter: blur(15px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .offcanvas-logo:hover {
            transform: scale(1.1) rotate(5deg);
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .btn-close-white {
            position: relative;
            z-index: 1;
            opacity: 0.8;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }

        .offcanvas-body {
            padding: 30px 20px;
            background: linear-gradient(180deg, transparent 0%, rgba(232, 245, 232, 0.3) 100%);
        }

        /* 🌿 Ecological Navigation Links */
        .offcanvas .nav-link {
            color: var(--text-dark) !important;
            font-weight: 600;
            padding: 18px 24px;
            margin: 10px 0;
            border-radius: 16px;
            transition: all 0.4s ease;
            border: 2px solid transparent;
            background: linear-gradient(135deg, var(--pure-white) 0%, rgba(232, 245, 232, 0.5) 100%);
            box-shadow: 0 4px 12px rgba(27, 94, 32, 0.1);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .offcanvas .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(76, 175, 80, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .offcanvas .nav-link:hover::before {
            left: 100%;
        }

        .offcanvas .nav-link:hover {
            background: linear-gradient(135deg, var(--light-green) 0%, var(--mint-green) 100%);
            color: var(--forest-green) !important;
            border-color: var(--accent-green);
            transform: translateX(12px) scale(1.02);
            box-shadow: 0 8px 25px rgba(27, 94, 32, 0.2);
        }

        .offcanvas .nav-link i {
            font-size: 18px;
            width: 24px;
            text-align: center;
            color: var(--accent-green);
        }

        .offcanvas .nav-link:hover i {
            color: var(--forest-green);
            transform: scale(1.1);
        }

        /* 🚪 Logout Link Special Styling */
        .offcanvas .nav-link.text-danger {
            color: #dc3545 !important;
            background: linear-gradient(135deg, #fff5f5 0%, #fed7d7 100%);
            border-color: #fed7d7;
        }

        .offcanvas .nav-link.text-danger:hover {
            background: linear-gradient(135deg, #fed7d7 0%, #fc8181 100%);
            color: #c53030 !important;
            border-color: #fc8181;
        }

        .offcanvas .nav-link.text-danger i {
            color: #dc3545;
        }

        /* 🔔 Enhanced Alert Messages */
        .alert {
            margin: 20px;
            border-radius: 16px;
            border: none;
            box-shadow: var(--shadow);
            font-weight: 500;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: currentColor;
            opacity: 0.3;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: var(--forest-green);
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }

        /* 🎯 Content Cards with Ecological Design */
        .content-card {
            background: linear-gradient(135deg, var(--pure-white) 0%, var(--light-green) 100%);
            border-radius: 20px;
            box-shadow: var(--shadow);
            margin: 20px;
            padding: 35px;
            border: 2px solid rgba(76, 175, 80, 0.1);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .content-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(76, 175, 80, 0.1) 0%, transparent 70%);
            transform: translate(50%, -50%);
        }

        .content-card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-8px);
            border-color: var(--accent-green);
        }

        /* 🌱 Enhanced Buttons */
        .btn-primary {
            background: var(--gradient-eco);
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--secondary-green) 0%, var(--sage-green) 100%);
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: var(--shadow);
        }

        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }

        /* 📱 Enhanced Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                height: 70px;
                padding: 0 15px;
            }

            .navbar-center {
                font-size: 1.3rem;
            }

            .navbar-center i {
                font-size: 1.2rem;
            }

            .menu-toggle-btn {
                width: 42px;
                height: 42px;
                font-size: 16px;
            }

            .content-card {
                margin: 15px;
                padding: 25px;
            }

            .offcanvas {
                width: 280px;
            }

            .user-profile {
                padding: 6px 15px;
            }

            .user-avatar {
                width: 35px;
                height: 35px;
            }

            .offcanvas-logo {
                height: 40px;
                width: 40px;
            }
        }

        /* 🌊 Floating Action Elements */
        .floating-elements {
            position: fixed;
            bottom: 30px;
            right: 30px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            z-index: 1000;
        }

        .floating-btn {
            background: var(--gradient-eco);
            color: var(--pure-white);
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            transition: all 0.3s ease;
            box-shadow: var(--shadow);
            backdrop-filter: blur(10px);
        }

        .floating-btn:hover {
            transform: scale(1.15);
            box-shadow: var(--shadow-hover);
        }

        /* ✨ Enhanced Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeIn 0.8s ease forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* 🎨 Ecological Loading Animation */
        @keyframes leafGrow {
            0% { transform: scale(0.8) rotate(-5deg); }
            50% { transform: scale(1.1) rotate(2deg); }
            100% { transform: scale(1) rotate(0deg); }
        }

        .eco-animation {
            animation: leafGrow 2s ease-in-out infinite;
        }

        /* 🌟 Enhanced Hover Effects */
        .hover-eco {
            transition: all 0.3s ease;
        }

        .hover-eco:hover {
            filter: drop-shadow(0 8px 16px rgba(76, 175, 80, 0.3));
        }

        /* 🎯 Hide hamburger menu for guests */
        .navbar-left.guest-mode {
            opacity: 0;
            pointer-events: none;
        }
        
    </style>
    
</head>

@php
    $route = Route::current();
    $routeName = $route->getName();
@endphp

<body>
    <div id="app">
        <!-- 🌲 Enhanced Ecological Navigation Bar -->
      <nav class="navbar navbar-expand-lg">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <!-- 🎯 Left Section -->
        <div class="navbar-left {{ !Auth::check() ? 'guest-mode' : '' }}">
            @auth
                <button class="menu-toggle-btn" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                    <img src="https://alfsahel.com/front/img/logo.png" class="navbar-logo hover-zoom" alt="Alf Sahel Logo" style="height: 60px; width: auto;" />
                </button>
            @endauth
        </div>

        <!-- 🎯 Center Section: Titre -->
        <div class="navbar-center mx-auto">
            <b class="border-bottom border-black border-2 no-break text-white">
                <em>Gestion Documents</em>
            </b>
        </div>

        <!-- 🎯 Right Section -->
        <div class="navbar-right">
            @guest
                @if (Route::has('login'))
                    <a class="login-link" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt"></i>
                        {{ __('Login') }}
                    </a>
                @endif
            @else
                <!-- Dropdown utilisateur (inchangé) -->
                <div class="dropdown">
                    <a class="user-profile dropdown-toggle"
                       href="#"
                       role="button"
                       id="userDropdown"
                       data-bs-toggle="dropdown"
                       data-bs-auto-close="true"
                       aria-expanded="false"
                       onclick="toggleUserDropdown(event)">
                        @if (Auth::user()->profile_picture)
                            <img class="user-avatar"
                                 src="{{ route('profile.image', basename(auth()->user()->profile_picture)) }}"
                                 alt="user" />
                        @else
                            <span class="user-avatar">
                                <i class="fa fa-user"></i>
                            </span>
                        @endif
                        <span class="fw-semibold">{{ Auth::user()->nom }}</span>
                    </a>
                  <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
    <li>
        <a class="dropdown-item" href="{{ url('/home') }}">
            <i class="fas fa-home me-2"></i> Accueil
        </a>
    </li>

    @auth
        <li>
            <a class="dropdown-item" href="{{ route('files.index') }}">
                <i class="fas fa-building me-2"></i> Les départements
            </a>
        </li>

        @if (Auth::user()->isRH())
            <li>
                <a class="dropdown-item" href="{{ route('annuaire.index') }}">
                    <i class="fas fa-users-cog me-2"></i> Gestion Utilisateurs
                </a>
            </li>
        @endif
    @endauth

    <li><hr class="dropdown-divider"></li>

    <li>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="dropdown-item" onclick="handleLogout(event)">
                <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
            </button>
        </form>
    </li>
</ul>


                </div>
            @endguest
        </div>
    </div>
</nav>

        <!-- 🌿 Enhanced Ecological Offcanvas Menu -->
        <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasNavbarLabel">
                    <i class="fas fa-seedling me-2"></i>
                    Menu Navigation
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav">
                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item fade-in">
                                <a class="nav-link" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt"></i>
                                    {{ __('Login') }}
                                </a>
                            </li>
                        @endif
                    @else
                        <!-- 👤 User Menu Items -->
                        <!-- <li class="nav-item fade-in">
                            <a class="nav-link" href="{{route('home')}}">
                                <i class="fas fa-user-circle"></i>
                                {{__('Profile')}}
                            </a>
                        </li> -->

                        @if (Auth::user()->isRH())
                            <li class="nav-item fade-in">
                                <a class="nav-link" href="{{route('annuaire.index')}}">
                                    <i class="fas fa-users-cog"></i>
                                    {{__('Gestion Utilisateurs')}}
                                </a>
                            </li>
                        @endif

                  @auth
  
        <li class="nav-item fade-in">
            <a class="nav-link" href="{{ route('files.index') }}">
                <i class="fas fa-building"></i>
                Files (Liste départements)
            </a>
        </li>
    
@endauth
<!-- 
                        <li class="nav-item fade-in">
                            <a class="nav-link" href="{{ route('files.department', ['department' => Auth::user()->service]) }}">
                                <i class="fas fa-folder-open"></i>
                                {{__('Files')}}
                            </a>
                        </li> -->

                        <!-- <li class="nav-item fade-in">
                            <a id="logout-link" class="nav-link text-danger" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i>
                                {{ __('Logout') }}
                            </a> -->
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>

        <!-- 🔔 Enhanced Alert Messages -->
        @if ($errors->any() || session('error'))
            <div id="dynamicErrorAlert" class="alert alert-danger fade-in" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Erreur:</strong>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                {{ session('error') }}
            </div>
        @endif

        @if (session('succes'))
            <div id="dynamicSuccessAlert" class="alert alert-success fade-in" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Succès:</strong>
                {{ session('succes') }}
            </div>
        @endif

        <!-- 🌱 Main Content Area -->
        <main class="py-4">
            @yield('content')
        </main>

        <!-- 🌊 Floating Action Elements -->
        <div class="floating-elements">
            <button class="floating-btn hover-eco" title="Retour en haut" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
                <i class="fas fa-arrow-up"></i>
            </button>
        </div>
    </div>

    <!-- 🎨 Enhanced JavaScript for Ecological Interactions -->
    <script>
        // 🌱 Enhanced Auto-hide alerts with eco-friendly animation
     unction initializeProfileDropdown() {
    const dropdownToggle = document.getElementById('userDropdown');
    const dropdownMenu = dropdownToggle?.nextElementSibling;
    
    if (!dropdownToggle || !dropdownMenu) return;

    // Remove any existing event listeners
    dropdownToggle.removeEventListener('click', toggleUserDropdown);
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.dropdown')) {
            closeDropdown();
        }
    });

    // Close dropdown on escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeDropdown();
        }
    });

    // Prevent dropdown from closing when clicking inside
    dropdownMenu.addEventListener('click', function(event) {
        event.stopPropagation();
    });
}

function toggleUserDropdown(event) {
    event.preventDefault();
    event.stopPropagation();
    
    const dropdownToggle = document.getElementById('userDropdown');
    const dropdownMenu = dropdownToggle?.nextElementSibling;
    
    if (!dropdownToggle || !dropdownMenu) return;

    const isOpen = dropdownMenu.classList.contains('show');
    
    // Close all other dropdowns first
    closeAllDropdowns();
    
    if (!isOpen) {
        // Open this dropdown
        dropdownToggle.setAttribute('aria-expanded', 'true');
        dropdownMenu.classList.add('show');
        dropdownToggle.classList.add('show');
        
        // Position the dropdown correctly
        positionDropdown(dropdownToggle, dropdownMenu);
    }
}

function closeDropdown() {
    const dropdownToggle = document.getElementById('userDropdown');
    const dropdownMenu = dropdownToggle?.nextElementSibling;
    
    if (dropdownToggle && dropdownMenu) {
        dropdownToggle.setAttribute('aria-expanded', 'false');
        dropdownMenu.classList.remove('show');
        dropdownToggle.classList.remove('show');
    }
}

function closeAllDropdowns() {
    document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
        menu.classList.remove('show');
    });
    document.querySelectorAll('.dropdown-toggle.show').forEach(toggle => {
        toggle.setAttribute('aria-expanded', 'false');
        toggle.classList.remove('show');
    });
}

function positionDropdown(toggle, menu) {
    const rect = toggle.getBoundingClientRect();
    const menuRect = menu.getBoundingClientRect();
    const windowWidth = window.innerWidth;
    
    // Reset positioning
    menu.style.left = 'auto';
    menu.style.right = '0';
    menu.style.top = '100%';
    
    // Adjust if dropdown goes off screen
    if (rect.right - menuRect.width < 0) {
        menu.style.right = 'auto';
        menu.style.left = '0';
    }
}

function handleLogout(event) {
    event.preventDefault();
    
    // Optional: Add confirmation
    if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
        document.getElementById('logout-form').submit();
    }
}

// Fallback initialization for pages that load content dynamically
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeProfileDropdown);
} else {
    initializeProfileDropdown();
}

// Re-initialize if page content changes (for SPA-like behavior)
if (window.MutationObserver) {
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                // Check if navbar was added/modified
                const hasNavbar = Array.from(mutation.addedNodes).some(node => 
                    node.nodeType === 1 && (
                        node.classList?.contains('navbar') || 
                        node.querySelector?.('.navbar')
                    )
                );
                if (hasNavbar) {
                    setTimeout(initializeProfileDropdown, 100);
                }
            }
        });
    });
    
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
}

            // 🍃 Staggered fade-in animation for nav items
            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.15}s`;
            });

            // 🌿 Eco-friendly hover effects
            const ecoElements = document.querySelectorAll('.hover-eco');
            ecoElements.forEach(element => {
                element.addEventListener('mouseenter', function() {
                    this.style.filter = 'drop-shadow(0 8px 16px rgba(76, 175, 80, 0.4))';
                });
                element.addEventListener('mouseleave', function() {
                    this.style.filter = '';
                });
            });
        });

        // 🌊 Smooth scrolling for all internal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // 🌱 Eco-friendly loading state
        window.addEventListener('load', function() {
            document.body.classList.add('loaded');
        });

        // 🍃 Add subtle parallax effect to background
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const rate = scrolled * -0.5;
            document.body.style.backgroundPosition = `center ${rate}px`;
        });
    </script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialise tous les dropdowns
    var dropdowns = document.querySelectorAll('.dropdown-toggle');
    dropdowns.forEach(function(dropdown) {
        new bootstrap.Dropdown(dropdown);
    });
    
    // Empêche la fermeture quand on clique dans le dropdown
    document.querySelectorAll('.dropdown-menu').forEach(function(element) {
        element.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });
});
</script>
</body>
</html>