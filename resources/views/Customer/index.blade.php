@extends('layout.main')

@section('title', 'Home Page')
@section('styles')
@section('content')
    <style>
        /* HOME PAGE HERO IMAGE */
        .hero-section {
            position: relative;
            height: 90vh;
            width: 83%; /* your desired width */
            max-width: 1200px; /* optional: limit max width */
            margin: 0 auto; /* centers the section horizontally */
            background-image: url('/images/background.jpg'); 
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden; /* ensures overlay or content stays inside */
        }


        .hero-section .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.45);
        }

        .hero-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .hero-content h1 {
            font-size: 48px;
            font-weight: bold;
        }

       
        .product-card {
        display: flex;
        flex-direction: column;
        border-radius: 12px;
        background: #f9f9f9;
        padding: 10px;
        border: 1px solid #eee;
        transition: transform 0.2s;
        height: 100%;
    }

        .product-card:hover {
            transform: translateY(-3px);
        }

        .product-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .product-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
            margin-bottom: 10px;
        }

        .product-info h5 {
            margin: 0;
            font-size: 16px;
            font-weight: 500;
        }

        .product-info .text-muted {
            font-size: 13px;
            margin-top: 3px;
        }

        .product-price {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 8px;
        }

        .btn-group {
            display: flex;
            gap: 5px;
            justify-content: center;
        }

        .btn-buy, .btn-details {
            padding: 6px 12px;
            font-size: 13px;
            border-radius: 20px;
            border: none;
            cursor: pointer;
        }

        .btn-buy { background-color: #6bdd0dff; color: #fff; flex: 1; }
        .btn-details { background-color: #414cb6ff; color: #fff; flex: 1; }


        /* =================== RESPONSIVE DESIGN =================== */

        /* ---------- Tablet (768px - 991px) ---------- */
        @media (max-width: 991px) {

            .hero-section {
                height: 65vh;
                width: 95%;
            }

            .hero-content h1 {
                font-size: 36px;
            }

            .hero-content p {
                font-size: 16px;
            }

            .product-img {
                height: 160px;
            }

            .product-info h5 {
                font-size: 15px;
            }

            .product-price {
                font-size: 15px;
            }

            .btn-buy, .btn-details {
                font-size: 12px;
                padding: 6px 10px;
            }
        }

        /* ---------- Mobile (Below 768px) ---------- */
        @media (max-width: 768px) {

            .hero-section {
                height: 55vh;
                width: 100%;
            }

            .hero-content h1 {
                font-size: 28px;
            }

            .hero-content p {
                font-size: 14px;
            }

            .product-card {
                padding: 8px;
            }

            .product-img {
                height: 140px;
            }

            .product-info h5 {
                font-size: 14px;
            }

            .product-price {
                font-size: 14px;
            }

            .btn-buy, .btn-details {
                font-size: 12px;
                padding: 5px 8px;
            }
        }

        /* ---------- Small Phones (Below 480px) ---------- */
        @media (max-width: 480px) {

            .hero-section {
                height: 45vh;
            }

            .hero-content h1 {
                font-size: 22px;
            }

            .hero-content p {
                font-size: 13px;
            }

            .product-img {
                height: 120px;
            }

            .btn-buy, .btn-details {
                padding: 4px 6px;
                font-size: 11px;
            }
        }


    </style>
    @endsection

    <!-- ================= HOME PAGE HERO ================ -->
    <section class="hero-section">
        <div class="overlay"></div>

        <div class="hero-content text-center text-white">
            <h1>Welcome to Our Shop</h1>
            <p>Find the best deals and products here</p>
            <button class="btn btn-light px-4 py-2 mt-3">Shop Now</button>
        </div>
    </section>

    <!-- ================= PRODUCT / CART SECTION ================ -->
    <section class="container my-5">
        <h2 class="mb-4 text-center">Our Products</h2>
        <div class="row g-4" id="product-list">
            @foreach($products as $p)
            <div class="col-md-3">
                <div class="product-card">
                    <img src="/uploads/products/{{ $p->Pro_image }}" class="product-img" alt="{{ $p->Pro_name }}">
                    <div class="product-info">
                        <h5>{{ $p->Pro_name }}</h5>
                        <div class="text-muted">Size: {{ $p->Pro_size }} | Color: {{ $p->Pro_color }}</div>
                    </div>
                    <div class="product-price">${{ number_format($p->Pro_price, 2) }}</div>
                    <div class="btn-group">
                        <button class="btn-buy">Buy Now</button>
                    <a href="{{ route('product.detail', ['id' => $p->Pro_id]) }}" 
                            class="btn btn-primary px-1 rounded-pill">
                                Details
                        </a>

                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
<!-- ================= PAGINATION ================ -->
<div class="d-flex justify-content-center mb-5">
    {{ $products->links('pagination::bootstrap-5') }}
</div>
@endsection
