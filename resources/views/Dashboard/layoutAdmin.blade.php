<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=MuseoModerno:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: "MuseoModerno", sans-serif;
            background: #f5f7fa;
            font-family: "Poppins", sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #3d4d49ff;
            border-right: 1px solid #e3e3e3;
            padding: 20px;
            position: fixed;
        }

        .sidebar .nav-link {
            color: #fffcfcff;
            margin: 6px 0;
            border-radius: 10px;
            padding: 10px 15px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #eef1ff;
            color: #4a53ff;
        }

        /* Main Wrapper */
        .content {
            margin-left: 230px;
            padding: 30px;
        }

        /* Stats Cards */
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.05);
        }
        .order-color{
            background-color: #1799aa;
            color: #fff;
        }
        .total-order{
            background-color: #6a42daff;
            color: #fff;
        }
        .return-order{
            background-color: #e05a61ff;
            color: #fff;
        }
        .delivered-order{
            background-color: #c751d6ff;
            color: #fff;
        }
    </style>
    <style>
        @media print{
            .sidebar, .d-flex, .row.g-3.mb-4, .btn, form{ display:none !important; }
            .content{ margin:0; padding:0; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="mb-4 text-white text-center fw-bold">KStore</h4>
    <nav class="nav flex-column">
        <a class="nav-link active" href="{{route('dashboard.products')}}">Product List</a>
        <a class="nav-link" href="{{route('dashboard.users')}}">User List</a>
        <a class="nav-link" href="{{route('HomePage')}}">Home Page</a>
        <a class="nav-link" href="{{route('orders.index')}}">Show Orders</a>
        <a class="nav-link" href="{{route('order_details.index')}}">Order Details</a>
        <a class="nav-link" href="{{route('dashboard.Total_Product')}}">Total</a>
        <form action="{{ route('auth.logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100">Logout</button>
        </form>
    </nav>
</div>

<!-- Main Content -->
<div class="content">

    <!-- Top Bar -->
    <div class="d-flex justify-content-between mb-4">
        <input type="text" class="form-control w-50" placeholder="Search orders...">

        <button class="btn btn-primary">Create Order</button>
    </div>

    <!-- Stats Section -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stats-card total-order">
                <h6 class="text-center">{{ request()->routeIs('dashboard.users') ? 'Total Users' : 'Total Products' }}</h6>
                <h3 class="text-center">{{ $totalItems ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-3 ">
            <div class="stats-card order-color">
                <h6 class="text-center">Total Amount</h6>
                <h3 class="text-center">${{ number_format(($totalAmount ?? 0), 2) }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stats-card return-order">
                <h6 class="text-center">Return Orders</h6>
                <h3 class="text-center">0</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stats-card delivered-order">
                <h6 class="text-center">Delivered Orders</h6>
                <h3 class="text-center">12</h3>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    @yield('content')
    @yield('scripts')

</body>
</html>
