<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=yes">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">

    <title>Gestion de parc informatique</title>

    <!-- Fontfaces CSS-->
    <link href="{{ url('css/font-face.css') }}" rel="stylesheet" media="all">
    <link href="{{ url('vendor/font-awesome-5/css/fontawesome-all.min.css') }}" rel="stylesheet" media="all">
    <link href="{{ url('vendor/font-awesome-4.7/css/font-awesome.min.css') }}" rel="stylesheet" media="all">
    <link href="{{ url('vendor/mdi-font/css/material-design-iconic-font.min.css') }}" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href="{{ url('vendor/bootstrap-4.1/bootstrap.min.css') }}" rel="stylesheet" media="all">

    <!-- vendor CSS-->
    <link href="{{ url('vendor/animsition/animsition.min.css') }}" rel="stylesheet" media="all">
    <link href="{{ url('vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css') }}" rel="stylesheet" media="all">
    <link href="{{ url('vendor/wow/animate.css') }}" rel="stylesheet" media="all">
    <link href="{{ url('vendor/css-hamburgers/hamburgers.min.css') }}" rel="stylesheet" media="all">
    <link href="{{ url('vendor/slick/slick.css') }}" rel="stylesheet" media="all">
    <link href="{{ url('vendor/select2/select2.min.css') }}" rel="stylesheet" media="all">
    <link href="{{ url('vendor/perfect-scrollbar/perfect-scrollbar.css') }}" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="{{ url('css/theme.css') }}" rel="stylesheet" media="all">


    @yield('headScripts')
</head>

<body class="animsition">
<div class="page-wrapper">

    <!-- HEADER MOBILE-->
    <header class="header-mobile d-block d-lg-none">
        <div class="header-mobile__bar">
            <div class="container-fluid">
                <div class="header-mobile-inner">
                    
                    <button class="hamburger hamburger--slider" type="button">
                        <span class="hamburger-box">
                            <span class="hamburger-inner"></span>
                        </span>
                    </button>
                </div>
            </div>
        </div>
        <nav class="navbar-mobile">
            <div class="container-fluid">
                <ul class="navbar-mobile__list list-unstyled">
                    <li class="{{ request()->routeIs('Materiel.index') ? 'active' : '' }}">
                        <a href="{{ route('Materiel.index') }}">
                            <i class="fas fa-tachometer-alt"></i>Dashboard
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('statistique') ? 'active' : '' }}">
                        <a href="{{ route('statistique') }}">
                            <i class="fas fa-chart-bar"></i>Statistique</a>
                    </li>
                    <li class="{{ request()->routeIs('listMateriel') ? 'active' : '' }}">
                        <a href="{{ route('listMateriel') }}">
                            <i class="fas fa-table"></i>liste de matériels</a>
                    </li>
                    <li class="{{ request()->routeIs('monitoring') ? 'active' : '' }}">
                        <a href="{{ route('monitoring') }}">
                            <i class="fas fa-desktop"></i>monitoring 
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" >
                               <i class="fa fa-sign-out"></i> Logout
                            </button>

                        </form>
                    </li>
                    <li class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                        <a href="{{ route('profile.edit') }}">
                            <i class="fas fa-user"></i>Profile
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    <!-- END HEADER MOBILE-->

    <!-- MENU SIDEBAR-->
    <aside class="menu-sidebar d-none d-lg-block ">
        <div id="Title" class="text-center py-5 bg-primary text-white fs-4 fw-bold">
            <a href="/dashboard" class="text-white text-decoration-none">
                GPI
            </a>
        </div>
        <br>
        <div class="menu-sidebar__content js-scrollbar1">
            <nav class="navbar-sidebar">
                <ul class="list-unstyled navbar__list">
                    <li class="{{ request()->routeIs('Materiel.index') ? 'active' : '' }}">
                        <a href="{{ route('Materiel.index') }}">
                            <i class="fas fa-tachometer-alt"></i>Dashboard
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('statistique') ? 'active' : '' }}">
                        <a href="{{ route('statistique') }}">
                            <i class="fas fa-chart-bar"></i>Statistique</a>
                    </li>
                    <li class="{{ request()->routeIs('listMateriel') ? 'active' : '' }}">
                        <a href="{{ route('listMateriel') }}">
                            <i class="fas fa-table"></i>liste des matériels</a>
                    </li>
                    <li class="{{ request()->routeIs('monitoring') ? 'active' : '' }}">
                        <a href="{{ route('monitoring') }}">
                            <i class="fas fa-desktop"></i>monitoring reseaux
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                        <a href="{{ route('profile.edit') }}">
                            <i class="fas fa-user"></i>Profile
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" id="logoutBtn">
                                <i class="fa fa-sign-out"></i> <span id="LogoutSpan">Logout</span> 
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>
    <!-- END MENU SIDEBAR-->

    <!-- PAGE CONTAINER-->
    <div class="page-container">
        @yield('content')
    </div>
</div>

<script>
    var baseUrl = '{{ URL::to('/') }}';
</script>

<!-- Jquery JS-->
<script src="{{ url('vendor/jquery-3.2.1.min.js') }}"></script>
<!-- Bootstrap JS-->
<script src="{{ url('vendor/bootstrap-4.1/popper.min.js') }}"></script>
<script src="{{ url('vendor/bootstrap-4.1/bootstrap.min.js') }}"></script>
<!-- /vendor JS -->
<script src="{{ url('vendor/slick/slick.min.js') }}"></script>
<script src="{{ url('vendor/wow/wow.min.js') }}"></script>
<script src="{{ url('vendor/animsition/animsition.min.js') }}"></script>
<script src="{{ url('vendor/bootstrap-progressbar/bootstrap-progressbar.min.js') }}"></script>
<script src="{{ url('vendor/counter-up/jquery.waypoints.min.js') }}"></script>
<script src="{{ url('vendor/counter-up/jquery.counterup.min.js') }}"></script>
<script src="{{ url('vendor/circle-progress/circle-progress.min.js') }}"></script>
<script src="{{ url('vendor/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ url('vendor/chartjs/Chart.bundle.min.js') }}"></script>
<script src="{{ url('vendor/select2/select2.min.js') }}"></script>

<!-- Main JS-->
<script src="{{ url('js/main.js') }}"></script>

@yield('bottomScripts')
</body>
</html>
