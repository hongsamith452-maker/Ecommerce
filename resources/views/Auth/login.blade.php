@extends('layout.main')
@section('title', 'Login')
@section('content')
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 500px;
            margin-top: 50px;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .btn-primary {
            width: 100%;
        }
    </style>

<div class="container">
    <h2 class="mb-4 text-center">{{ isset($isAdmin) && $isAdmin ? 'Login Admin' : 'Login User' }}</h2>

    <!-- Display Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Login Form -->
    <form action="{{ isset($isAdmin) && $isAdmin ? route('admin.login.post') : route('auth.login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="Username" class="form-label">Username</label>
            <input type="text" class="form-control" id="Username" name="Username" value="{{ old('Username') }}" required>
        </div>

        <div class="mb-3">
            <label for="Password" class="form-label">Password</label>
            <input type="password" class="form-control" id="Password" name="Password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
        <a href="{{ route('auth.register') }}" 
            class="d-block text-decoration-none text-primary text-center">
                Register
        </a>
    </form>
</div>
@endsection
