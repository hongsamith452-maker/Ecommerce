<div class="header">
    <div class="title">Thanks For Your Business!</div>
    <div class="subtitle">Order #{{ $order->Order_id }}</div>
    <div class="datetime">
        {{ \Carbon\Carbon::parse($order->Order_date)->format('l, M d Y') }}
    </div>
    <div class="divider"></div>
</div>

<table>
    <tr>
        <td>{{ $item->name_norm }}</td>
        <td>{{ $item->qty_norm }}</td>
        <td>${{ number_format($item->price_norm,2) }}</td>
        <td>${{ number_format($item->total_price,2) }}</td>
    </tr>
</table>
