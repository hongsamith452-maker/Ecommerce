@extends('Dashboard.layoutAdmin')
@section('title','Total Amount')
@section('content')
<style>
    body{
        font-family: "MuseoModerno", sans-serif;
    }
</style>

<div class="container mt-4">

    <h2 class="mb-2 text-small">📦 Product Summary</h2>
    <!-- Product List -->
    <div class="card shadow-sm p-3">
        <h4 class="mb-3">Product List</h4>
        <div style="max-height: 300px; overflow-y: auto;">
            <table class="table align-middle">
                <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                    <tr>
                        <th>No</th>
                        <th>Product Name</th>
                        <th>Quantity (sold)</th>
                        <th>Price ($)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->Pro_name }}</td>
                        <td>{{ $productQuantities[$p->Pro_id] ?? 0 }}</td>
                        <td>${{ number_format($p->Pro_price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
