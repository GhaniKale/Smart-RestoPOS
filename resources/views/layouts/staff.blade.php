<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Smart RestoPOS')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/staff.css'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="font-sans antialiased">
    <div class="d-flex" id="wrapper">
        <!-- Sidebar-->
        <div class="border-end bg-white" id="sidebar-wrapper">
            <div class="sidebar-heading border-bottom bg-light">Smart RestoPOS</div>
            <div class="list-group list-group-flush">
                <a class="list-group-item list-group-item-action list-group-item-light p-3" href="{{ route('admin.dashboard') }}">
                    <i class="bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a class="list-group-item list-group-item-action list-group-item-light p-3" href="{{ route('pos.index') }}">
                    <i class="bi-cash-register me-2"></i>POS
                </a>
                <a class="list-group-item list-group-item-action list-group-item-light p-3" href="#!">
                    <i class="bi-receipt me-2"></i>Orders
                </a>
                <a class="list-group-item list-group-item-action list-group-item-light p-3" href="{{ route('admin.products.index') }}">
                    <i class="bi-box-seam me-2"></i>Products
                </a>
                <a class="list-group-item list-group-item-action list-group-item-light p-3" href="{{ route('admin.categories.index') }}">
                    <i class="bi-tags me-2"></i>Categories
                </a>
                <a class="list-group-item list-group-item-action list-group-item-light p-3" href="{{ route('admin.users.index') }}">
                    <i class="bi-people me-2"></i>Users
                </a>
                <a class="list-group-item list-group-item-action list-group-item-light p-3" href="{{ route('admin.settings.index') }}">
                    <i class="bi-gear me-2"></i>Settings
                </a>
            </div>
        </div>
        <!-- Page content wrapper-->
        <div id="page-content-wrapper">
            <!-- Top navigation-->
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="sidebarToggle"><i class="bi-list"></i></button>
                    <div class="ms-auto d-flex align-items-center">
                        <div class="me-3">
                            <span id="current-date"></span>, <span id="current-time"></span>
                        </div>
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="https://github.com/mdo.png" alt="" width="32" height="32" class="rounded-circle me-2">
                                <strong>{{ Auth::user()->name }}</strong>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end text-small shadow" aria-labelledby="dropdownUser1">
                                <li><a class="dropdown-item" href="#">Profile</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item" type="submit">Sign out</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Page content-->
            <main class="container-fluid p-4">
                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        /*!
         * Start Bootstrap - Simple Sidebar v6.0.5 (https://startbootstrap.com/template/simple-sidebar)
         * Copyright 2013-2022 Start Bootstrap
         * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-simple-sidebar/blob/master/LICENSE)
         */
        window.addEventListener('DOMContentLoaded', event => {

            // Toggle the side navigation
            const sidebarToggle = document.body.querySelector('#sidebarToggle');
            if (sidebarToggle) {
                // Uncomment Below to persist sidebar toggle between refreshes
                // if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
                //     document.body.classList.toggle('sb-sidenav-toggled');
                // }
                sidebarToggle.addEventListener('click', event => {
                    event.preventDefault();
                    document.body.classList.toggle('sb-sidenav-toggled');
                    localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
                });
            }

            function updateTime() {
                const dateElement = document.getElementById('current-date');
                const timeElement = document.getElementById('current-time');
                const now = new Date();
                dateElement.innerText = now.toLocaleDateString('id-ID', { dateStyle: 'full' });
                timeElement.innerText = now.toLocaleTimeString('id-ID', { timeStyle: 'short' });
            }
            updateTime();
            setInterval(updateTime, 1000);

        });
    </script>
</body>

</html>