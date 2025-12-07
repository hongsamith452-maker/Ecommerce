<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
     public function store(Request $request)
    {
        $request->validate([
            'Pro_name' => 'required',
            'Pro_description' => 'nullable',
            'Pro_category' => 'required',
            'Pro_color' => 'nullable',
            'Pro_size' => 'nullable',
            'Pro_price' => 'required|numeric',
            'Pro_image' => 'nullable|image|mimes:jpg,png,jpeg',
            'Pro_date' => 'required|date'
        ]);

        $fileName = null;

        // Upload Image
        if ($request->hasFile('Pro_image')) {
            $fileName = time() . '.' . $request->Pro_image->extension();
            $request->Pro_image->move(public_path('uploads/products'), $fileName);
        }

        DB::table('products')->insert([
            'Pro_name' => $request->Pro_name,
            'Pro_description' => $request->Pro_description,
            'Pro_category' => $request->Pro_category,
            'Pro_color' => $request->Pro_color,
            'Pro_size' => $request->Pro_size,
            'Pro_price' => $request->Pro_price,
            'Pro_image' => $fileName,
            'Pro_date' => $request->Pro_date,
        ]);

        return back()->with('success', 'Product added successfully!');
    }
    public function create()
    {
        $categories = DB::table('categories')->get();

        return view('Dashboard.product', compact('categories'));
    }
    public function edit($id)
    {
        $categories = DB::table('categories')->get();
        $product = DB::table('products')->where('Pro_id', $id)->first();
        if (!$product) {
            return redirect()->route('dashboard.products')->with('error', 'Product not found');
        }
        return view('Dashboard.product', compact('categories', 'product'));
    }
    //function show product
     public function showProducts()
    {
        $products = DB::table('products')->paginate(8);

        return view('Customer.index', compact('products'));
    }
    public function showProductsAdmin()
    {
        $products = DB::table('products')->get();
        $categories = DB::table('categories')->get();
        $totalItems = DB::table('order_details')->sum('Quantity');
        $totalAmount = DB::table('order_details')->selectRaw('SUM(Quantity * Price) as total_amount')->value('total_amount');

        return view('dashboard.show_product', compact('products', 'categories', 'totalItems', 'totalAmount'));
    }


    public function showProductDetail($id)
    {
        $product = DB::table('products')->where('Pro_id', $id)->first();

        return view('Customer.product_details', compact('product'));
    }
    public function showProductDetailAdmin($id)
    {
        $product = DB::table('products')->where('Pro_id', $id)->first();

        return view('Customer.product_details', compact('product'));
    }
    //function for update product
    public function update(Request $request, $id)
    {
        $request->validate([
            'Pro_name' => 'required',
            'Pro_description' => 'nullable',
            'Pro_category' => 'required',
            'Pro_color' => 'nullable',
            'Pro_size' => 'nullable',
            'Pro_price' => 'required|numeric',
            'Pro_image' => 'nullable|image|mimes:jpg,png,jpeg',
            'Pro_date' => 'required|date'
        ]);
        // Find product
        $product = DB::table('products')->where('Pro_id', $id)->first();
        if (!$product) {
            return back()->with('error', 'Product not found');
        }

        $fileName = $product->Pro_image; // keep old image

        // If new image uploaded → replace old image
        if ($request->hasFile('Pro_image')) {

            // Delete old image if exists
            if ($fileName && file_exists(public_path('uploads/products/' . $fileName))) {
                unlink(public_path('uploads/products/' . $fileName));
            }

            // Upload new image
            $fileName = time() . '.' . $request->Pro_image->extension();
            $request->Pro_image->move(public_path('uploads/products'), $fileName);
        }

        // Update DB
        DB::table('products')->where('Pro_id', $id)->update([
            'Pro_name' => $request->Pro_name,
            'Pro_description' => $request->Pro_description,
            'Pro_category' => $request->Pro_category,
            'Pro_color' => $request->Pro_color,
            'Pro_size' => $request->Pro_size,
            'Pro_price' => $request->Pro_price,
            'Pro_image' => $fileName,
            'Pro_date' => $request->Pro_date,
        ]);

        return redirect()->route('dashboard.products')->with('success', 'Product updated successfully!');
    }
    //function for delete prouct
    public function delete($id)
    {
        $product = DB::table('products')->where('Pro_id', $id)->first();

        if (!$product) {
            return back()->with('error', 'Product not found');
        }

        // Delete image file
        if ($product->Pro_image && file_exists(public_path('uploads/products/' . $product->Pro_image))) {
            unlink(public_path('uploads/products/' . $product->Pro_image));
        }

        // Delete product from DB
        DB::table('products')->where('Pro_id', $id)->delete();

        return redirect()->route('dashboard.products')->with('success', 'Product deleted successfully!');
    }


    public function TotalProduct()
    {
        $products = DB::table('products')->get();
        $totalItems = DB::table('products')->count();
        $totalAmount = DB::table('products')->sum('Pro_price');

        // Quantities based on order_details (sold quantities)
        $totalQuantity = DB::table('order_details')->sum('Quantity');
        $productQuantities = DB::table('order_details')
            ->select('Pro_id', DB::raw('SUM(Quantity) as qty'))
            ->groupBy('Pro_id')
            ->pluck('qty', 'Pro_id');

        return view('dashboard.Total_Product', compact('products', 'totalItems', 'totalAmount', 'totalQuantity', 'productQuantities'));
    }
}
