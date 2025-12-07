<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
     public function store(Request $request)
    {
        $request->validate([
            'Cat_name' => 'required',
            'Pro_image' => 'nullable|image|mimes:jpg,png,jpeg',
            'Cat_description' => 'nullable'
        ]);

        $fileName = null;

        // Upload Image
        if ($request->hasFile('Pro_image')) {
            $fileName = time() . '.' . $request->Pro_image->extension();
            $request->Pro_image->move(public_path('uploads/categories'), $fileName);
        }

        DB::table('categories')->insert([
            'Cat_name' => $request->Cat_name,
            'Pro_image' => $fileName,
            'Cat_description' => $request->Cat_description,
        ]);

        return back()->with('success', 'Category added successfully!');
    }
}
