<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @yield('styles')

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Font -->
     <link href="https://fonts.googleapis.com/css2?family=MuseoModerno:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        body{
                font-family: "MuseoModerno", sans-serif;
                padding-top: 80px;
            }
            /* NAVBAR STYLE */
            .search-box {
                width: 550px;
                border-radius: 50px;
                overflow: hidden;
                border: 2px solid #ddd;
            }

            .search-input {
                border: none;
                padding-left: 20px;
                height: 45px;
                outline: none;
                width: 100%;
            }

            .search-btn {
                background-color: black;
                border-radius: 50%;
                width: 55px;
                height: 45px;
                border: none;
            }

            .nav-icon {
                font-size: 22px;
                margin-left: 20px;
                cursor: pointer;
            }

            .nav-link-custom {
                margin-left: 10px;
                font-size: 14px;
            }

            .nav-icon {
    font-size: 20px;
    cursor: pointer;
    color: #333;
}

.dropdown-menu a {
    font-weight: 500;
}

    </style>
</head>
<body>
    <!-- ================= NAVBAR ================ -->
    <nav class="navbar bg-white shadow-sm px-4 py-3 fixed-top d-flex justify-content-between align-items-center">
    <!-- Logo -->
    <a class="navbar-brand" href="#">
        <img src="/images/logo.png" height="35">
    </a>

    <!-- Search Box -->
    <div class="search-box d-flex align-items-center mx-auto">
        <input type="text" class="search-input" placeholder="Search here...">
        <i class="fa-solid fa-qrcode px-3"></i>
        <button class="search-btn d-flex justify-content-center align-items-center">
            <i class="fa fa-search text-white"></i>
        </button>
    </div>

    <!-- Right Icons -->
    <div class="d-flex align-items-center">

        <!-- List / Hamburger Dropdown -->
        <div class="dropdown me-3">
            <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-solid fa-bars nav-icon"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ url('/') }}">Home</a></li>
                <li><a class="dropdown-item" href="#about">About</a></li>
                <li><a class="dropdown-item" href="#contact">Contact</a></li>
            </ul>
        </div>

        <!-- Language Dropdown -->
        <div class="dropdown mx-3">
            <a class="nav-link dropdown-toggle nav-link-custom" href="#" data-bs-toggle="dropdown">
                EN / KHR
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">English</a></li>
                <li><a class="dropdown-item" href="#">Khmer</a></li>
            </ul>
        </div>

        <!-- User -->
        <i class="fa-regular fa-user nav-icon"></i>
        <a href="{{ route('auth.register') }}" class="nav-link nav-link-custom">Sign in </a>

        <!-- Cart -->
        <i class="fa-solid fa-cart-shopping nav-icon ms-3"></i>
    </div>
</nav>


    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.dropdown-toggle').forEach(function(el){
            new bootstrap.Dropdown(el);
        });
    </script>
    @yield('scripts')
    <footer class="bg-dark text-white py-2">
    <div class="container text-center">

        <!-- Social Icons -->
        <div class="mb-2">
            <a href="#" class="text-white mx-3 fs-4"><i class="fab fa-facebook"></i></a>
            <a href="#" class="text-white mx-3 fs-4"><i class="fab fa-twitter"></i></a>
            <a href="#" class="text-white mx-3 fs-4"><i class="fab fa-youtube"></i></a>
            <a href="https://t.me/Hongsamith_me" class="text-white mx-3 fs-4"><i class="fab fa-telegram"></i></a>
            <a href="#" class="text-white mx-3 fs-4"><i class="fab fa-tiktok"></i></a>
        </div>

        <!-- Projects Section -->
        <!-- <h6 class="mb-3">Personal Projects:</h6>

        <div class="d-flex justify-content-center gap-3 mb-4">
            <a href="#" class="btn btn-outline-light px-4">WordPress Development</a>
            <a href="#" class="btn btn-outline-light px-4">PHP Development</a>
        </div> -->

        <!-- Footer Bottom -->
        <h4 class="fw-bold">KStore</h4>
        <p class="mb-0">Copyright © 2020 KStore</p>
        <p class="mb-0">All Rights Reserved. Developed By KStore</p>

    </div>
</footer>


</body>
</html>
