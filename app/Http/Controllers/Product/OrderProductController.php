<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderProductController extends Controller
{
    public function OrderProduct(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'total_quantity' => 'required|integer',
            'order_total' => 'required|numeric'
        ]);

        $itemsInserted = 0;
        $orderId = DB::transaction(function () use ($request, &$itemsInserted) {
            $orderId = DB::table('orders')->insertGetId([
                'Customer_name' => $request->customer_name,
                'Customer_phone' => $request->customer_phone,
                'Product_name' => 'Multiple Items',
                'Total_quantity' => $request->total_quantity,
                'Order_total' => $request->order_total,
                'Order_date' => Carbon::now()->toDateString(),
                'User_id' => auth()->id() ?? null,
            ]);

            $cart = $request->input('cart', []);
            foreach ($cart as $item) {
                DB::table('order_details')->insert([
                    'Order_id' => $orderId,
                    'Pro_id' => $item['pro_id'] ?? null,
                    'Pro_name' => $item['name'] ?? 'Item',
                    'Size' => $item['size'] ?? null,
                    'Color' => $item['color'] ?? null,
                    'Quantity' => (int)($item['qty'] ?? 1),
                    'Price' => (float)($item['price'] ?? 0),
                ]);
                $itemsInserted++;
            }

            return $orderId;
        });

        return response()->json([
            'success' => true,
            'message' => 'Order saved successfully!',
            'order_id' => $orderId,
            'items_count' => $itemsInserted
        ]);
    }

    public function show(int $id)
    {
        $order = DB::table('orders')->where('Order_id', $id)->first();
        $items = DB::table('order_details')->where('Order_id', $id)->get();

        return response()->json([
            'order' => $order,
            'items' => $items,
        ]);
    }
    public function showOrder($id)
    {
    // Get order
    $order = DB::table('orders')->where('Order_id', $id)->first();

    if (!$order) {
        return abort(404, 'Order not found');
    }

    // Get order details
    $items = DB::table('order_details')
        ->where('Order_id', $id)
        ->get();

    // Calculate totals
    $totalItems = 0;
    $totalAmount = 0;

    foreach ($items as $item) {
        $item->total_price = $item->Quantity * $item->Price;
        $totalItems += $item->Quantity;
        $totalAmount += $item->total_price;
    }

        return view('dashboard.show_order', compact('order', 'items', 'totalItems', 'totalAmount'));
    }

    public function index()
    {
        $orders = DB::table('orders')->orderByDesc('Order_id')->get();
        return view('dashboard.orders', compact('orders'));
    }

    public function detailsIndex()
    {
        $details = DB::table('order_details')
            ->join('orders', 'order_details.Order_id', '=', 'orders.Order_id')
            ->select('order_details.*', 'orders.Customer_name', 'orders.Order_date')
            ->orderByDesc('order_details.Order_id')
            ->get();

        $totalItems = DB::table('order_details')->sum('Quantity');
        $totalAmount = DB::table('order_details')->selectRaw('SUM(Quantity * Price) as total_amount')->value('total_amount');

        return view('dashboard.order_details', compact('details', 'totalItems', 'totalAmount'));
    }

    public function delete($id)
    {
        DB::transaction(function () use ($id) {
            DB::table('order_details')->where('Order_id', $id)->delete();
            DB::table('orders')->where('Order_id', $id)->delete();
        });
        return redirect()->route('orders.index')->with('success', 'Order deleted successfully!');
    }
    // ===========================================
    // 🔥 NEW: DELETE ORDER + DETAILS
    // ===========================================
    public function deleteOrder($id)
    {
        DB::transaction(function () use ($id) {

            DB::table('order_details')->where('Order_id', $id)->delete();
            DB::table('orders')->where('Order_id', $id)->delete();

        });

        return redirect()->back()->with('success', 'Order deleted successfully!');
    }
    // ==========================
    // Print single order item
    // ==========================
    public function print($orderId)
{
    $order = DB::table('orders')->where('Order_id', $orderId)->first();
    if (!$order) return abort(404, 'Order not found');

    $items = DB::table('order_details')->where('Order_id', $orderId)->get();
    $totalItems = 0; $totalAmount = 0;

    foreach ($items as $item) {
        $item->total_price = $item->Quantity * $item->Price;
        $totalItems += $item->Quantity;
        $totalAmount += $item->total_price;
    }

    return view('dashboard.print_order', compact('order', 'items', 'totalItems', 'totalAmount'));
}

public function printItem($orderId, $itemId)
{
    $order = DB::table('orders')->where('Order_id', $orderId)->first();
    if (!$order) return abort(404, 'Order not found');

    $item = DB::table('order_details')
        ->where('Order_id', $orderId)
        ->where('id', $itemId)
        ->first();

    if (!$item) return abort(404, 'Order item not found');

    $item->total_price = $item->Quantity * $item->Price;
    $item->name_norm = $item->Pro_name ?? $item->product_name ?? 'Item';
    $item->qty_norm = $item->Quantity;
    $item->price_norm = $item->Price;

    return view('dashboard.print_order_item', compact('order', 'item'));
}


}
