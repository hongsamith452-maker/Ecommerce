@extends('Dashboard.layoutAdmin')
@section('content')
<div class="container mt-4">

    <h2 class="mb-3">Order Details</h2>
    

    <!-- Order Information -->
    <div class="card mb-3">
        <div class="card-body">
            <h4>Customer: {{ $order->Customer_name }}</h4>
            <p><strong>Phone:</strong> {{ $order->Customer_phone }}</p>
            <p><strong>Order Date:</strong> {{ $order->Order_date }}</p>
            <p><strong>Total Quantity:</strong> {{ $totalItems }}</p>
            <p><strong>Total Amount ($):</strong> {{ number_format($totalAmount, 2) }}</p>
        </div>
    </div>

    <!-- Order Items Table -->
    <div class="card">
        <div class="card-header">
            <h5>Order Items</h5>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item Name</th>
                        <th>Size</th>
                        <th>Color</th>
                        <th>Qty</th>
                        <th>Price ($)</th>
                        <th>Total ($)</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->Pro_name }}</td>
                        <td>{{ $item->Size }}</td>
                        <td>{{ $item->Color }}</td>
                        <td>{{ $item->Quantity }}</td>
                        <td>${{ number_format($item->Price, 2) }}</td>
                        <td>${{ number_format($item->total_price, 2) }}</td>
                        <td>
                            @php($detailId = $item->id ?? ($item->Detail_id ?? null))
                            @if(!empty($detailId))
                            <a class="btn btn-sm btn-secondary" href="{{ route('order.item.print', [$order->Order_id ?? $order->id, $detailId]) }}" target="_blank">Print</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>
@endsection
@if(!empty($autoPrint))
<script>
    window.print();
    setTimeout(function(){ window.close(); }, 300);
</script>
@endif
