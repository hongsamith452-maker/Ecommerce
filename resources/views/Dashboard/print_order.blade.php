<div class="header">
    <div class="title">Store Receipt</div>
    <div class="subtitle">Order #{{ $order->Order_id }}</div>
</div>

<div class="divider"></div>

<table>
    @foreach ($items as $i)
    <tr>
        <td>{{ $i->Product_name }}</td>
        <td class="right">x{{ $i->Quantity }}</td>
        <td class="right">${{ number_format($i->Total,2) }}</td>
    </tr>
    @endforeach
</table>

<div class="divider"></div>

<p class="total right">Total: ${{ number_format($order->Order_total,2) }}</p>
