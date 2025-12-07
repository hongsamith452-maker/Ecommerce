@extends('Dashboard.layoutAdmin')
@section('title','Orders')
@section('content')

<style>
    body { font-family: "MuseoModerno", sans-serif; }
</style>

<div class="container mt-4">
    <h4 class="mb-3">Orders</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <div style="max-height: 300px; overflow-y: auto;">
                <table class="table align-middle">
                    <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                        <tr>
                            <th>No</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Date</th>
                            <th>Total Qty</th>
                            <th>Total ($)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $o)
                        <tr>
                            <td>{{ $o->Order_id }}</td>
                            <td>{{ $o->Customer_name }}</td>
                            <td>{{ $o->Customer_phone }}</td>
                            <td>{{ $o->Order_date }}</td>
                            <td>{{ $o->Total_quantity }}</td>
                            <td>${{ number_format($o->Order_total,2) }}</td>
                            <td>
                                <button class="btn btn-sm btn-secondary" onclick="printReceipt({{ $o->Order_id }})">Print Order</button>
                                <form action="{{ route('order.delete', $o->Order_id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this order?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No orders found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function printReceipt(orderId, itemId = null) {
    const url = itemId 
        ? `{{ url('/Dashboard/orders/item') }}/${orderId}/${itemId}/print`
        : `{{ url('/Dashboard/orders/print') }}/${orderId}`;

    fetch(url)
        .then(res => res.text())
        .then(html => {
            const win = window.open("", "_blank", "width=380,height=600");
            win.document.write(`
                <html>
                <head>
                    <title>Receipt</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 10px; }
                        .header { text-align: center; margin-bottom: 10px; }
                        .title { font-size: 20px; font-weight: bold; }
                        .subtitle { font-size: 16px; margin-bottom: 5px; }
                        .divider { border-bottom: 1px dashed #555; margin: 10px 0; }
                        table { width: 100%; font-size: 14px; border-collapse: collapse; margin-top:10px; }
                        td, th { padding: 4px 0; }
                        td.right, th.right { text-align: right; }
                        .total { font-size: 16px; font-weight: bold; }
                    </style>
                </head>
                <body>
                    ${html}
                    <script>
                        window.onload = () => { window.print(); window.onafterprint = () => window.close(); };
                    <\/script>
                </body>
                </html>
            `);
            win.document.close();
        })
        .catch(err => alert('Error printing receipt: ' + err.message));
}
</script>
@endsection
