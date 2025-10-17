<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(){
        $categories = Category::all(); 
        return view('Product.product', compact('categories'));
    }

    public function user_index(){
        return response()->json(Product::all(), 200);
    }

    public function product_datatables(){
        $products = Product::select(['id', 'name', 'price', 'category', 'stock', 'image', 'status'])
        ->where('status', 'active');;

        return DataTables::of($products)->make(true);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category' => 'required|string|max:255',
            'stock' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'status' => 'nullable|string|active',
        ]);

        $validated['status'] = $validated['status'] ?? 'active';

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('products', 'public');
            $validated['image'] = $path;
        }

        $product = Product::create($validated);

        return response()->json([
            'message' => '✅ Product added successfully!',
            'product' => $product,
        ]);
    }

    public function update(Request $request, $id){
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => '❌ Product not found.'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category' => 'required|string|max:255',
            'stock' => 'nullable|integer',
            'status' => 'nullable|string|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $validated['stock'] = $validated['stock'] ?? 0;
        $validated['status'] = $validated['status'] ?? $product->status;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('products', 'public');
            $validated['image'] = $path;
        } else {
            $validated['image'] = $product->image;
        }

        $product->update($validated);

        return response()->json([
            'message' => '✅ Product updated successfully!',
            'product' => $product
        ]);
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => '❌ Product not found.'
            ], 404);
        }

        $product->status = 'inactive';
        $product->save();

        return response()->json([
            'message' => '✅ Product set to inactive successfully!',
            'product' => $product
        ], 200);
    }
}
