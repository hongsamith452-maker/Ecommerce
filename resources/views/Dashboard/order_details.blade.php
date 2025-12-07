@extends('Dashboard.layoutAdmin')
@section('title','Order Details')
@section('content')
<style>
    body{
        font-family: "MuseoModerno", sans-serif;
    }
</style>
<div class="container mt-4">
    <h4 class="mb-3">Order Details</h4>
    <div class="card shadow-sm">
        <div class="card-body">
             <div style="max-height: 300px; overflow-y: auto;">
                <table class="table align-middle">
                    <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                        <tr>
                            <th>No</th>
                            <th>Order ID</th>
                            <th>Product</th>
                            <th>Size</th>
                            <th>Color</th>
                            <th>Qty</th>
                            <th>Price ($)</th>
                            <th>Total ($)</th>
                            <th>Customer</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($details as $index => $d)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $d->Order_id }}</td>
                            <td>{{ $d->Pro_name }}</td>
                            <td>{{ $d->Size }}</td>
                            <td>{{ $d->Color }}</td>
                            <td>{{ $d->Quantity }}</td>
                            <td>${{ number_format($d->Price, 2) }}</td>
                            <td>${{ number_format($d->Quantity * $d->Price, 2) }}</td>
                            <td>{{ $d->Customer_name }}</td>
                            <td>{{ $d->Order_date }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center">No order details found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
