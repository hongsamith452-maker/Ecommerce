@extends('layout.main')
@section('title','Insert Category')
@section('content')
<div class="container mt-4" style="max-width: 450px;">
    <div class="card shadow-sm p-3">
        <h5 class="mb-3 text-center">Add Category</h5>

        <form action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-2">
                <label class="form-label small">Category Name</label>
                <input type="text" class="form-control form-control-sm" name="Cat_name" id="Cat_name" required>
            </div>

            <div class="mb-2">
                <label class="form-label small">Category Image</label>
                <input type="file" class="form-control form-control-sm" name="Pro_image" id="Pro_image">
            </div>

            <div class="mb-2">
                <label class="form-label small">Description</label>
                <textarea class="form-control form-control-sm" rows="2" name="Cat_description" id="Cat_description"></textarea>
            </div>

            <button class="btn btn-primary btn-sm w-100" type="submit">Save Category</button>
        </form>
    </div>
</div>
@endsection
