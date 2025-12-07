@extends('Dashboard.layoutAdmin')
@section('title', isset($product) ? 'Edit Product' : 'Insert Product')
@section('content')
<style>
    .card-short {
        padding: 10px !important;
    }
    .card-short .form-label {
        margin-bottom: 2px;
        font-size: 12px;
    }
    .card-short .form-control-sm,
    .card-short .form-select-sm {
        padding: 3px 6px;
        font-size: 13px;
    }
    .card-short textarea {
        height: 45px !important; /* Smaller height */
    }
</style>

<div class="container mt-3" style="max-width: 420px;">
    <div class="card shadow-sm card-short">
        <h6 class="text-center mb-2">{{ isset($product) ? 'Edit Product' : 'Add Product' }}</h6>

        <form action="{{ isset($product) ? route('product.update', $product->Pro_id) : route('dashboard.product.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-1">
                <label class="form-label">Product Name</label>
                <input type="text" class="form-control form-control-sm" name="Pro_name" id="Pro_name" value="{{ $product->Pro_name ?? '' }}" required>
            </div>

            <div class="mb-1">
                <label class="form-label">Description</label>
                <textarea class="form-control form-control-sm" name="Pro_description" id="Pro_description">{{ $product->Pro_description ?? '' }}</textarea>
            </div>

            <div class="mb-1">
                <label class="form-label">Category</label>
                <select class="form-select form-select-sm" name="Pro_category" required>
                    <option disabled selected>Select Category</option>

                    @foreach ($categories as $cat)
                        <option value="{{ $cat->Cat_id }}" {{ isset($product) && $product->Pro_category == $cat->Cat_id ? 'selected' : '' }}>{{ $cat->Cat_name }}</option>
                    @endforeach

                </select>
            </div>


            <div class="row">
                <div class="col-6 mb-1">
                    <label class="form-label">Color</label>
                    <input type="text" class="form-control form-control-sm" name="Pro_color" id="Pro_color" value="{{ $product->Pro_color ?? '' }}">
                </div>

                <div class="col-6 mb-1">
                    <label class="form-label">Size</label>
                    <input type="text" class="form-control form-control-sm" name="Pro_size" id="Pro_size" value="{{ $product->Pro_size ?? '' }}">
                </div>
            </div>

            <div class="mb-1">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" class="form-control form-control-sm" name="Pro_price" id="Pro_price" value="{{ $product->Pro_price ?? '' }}" required>
            </div>

            <div class="mb-1">
                <label class="form-label">Product Image</label>
                <input type="file" class="form-control form-control-sm" name="Pro_image" id="Pro_image">
                @if(isset($product) && $product->Pro_image)
                    <div class="mt-2">
                        <img src="/uploads/products/{{ $product->Pro_image }}" width="80" class="rounded" style="object-fit: cover;">
                    </div>
                @endif
            </div>

            <div class="mb-2">
                <label class="form-label">Date</label>
                <input type="date" class="form-control form-control-sm" name="Pro_date" id="Pro_date" value="{{ $product->Pro_date ?? '' }}" required>
            </div>

            <button class="btn btn-success btn-sm w-100 mt-1" type="submit">{{ isset($product) ? 'Update Product' : 'Save Product' }}</button>

        </form>
    </div>
</div>

@endsection
