<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function records(){
        $records = Category::all();
        return response()->json($records);
    }
    public function getProducts($id){
        $products = Product::with('category')->where('category_id', $id)->get(); // 10 por página
        return response()->json($products, 201);

    }
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
        }

        $category = Category::create([
            'name'  => $request->name,
            'image' => $path,
        ]);

        return response()->json($category, 201);
    }
    public function update(Request $request, $id)
{
    $category = Category::findOrFail($id);

    $category->name = $request->input('name');

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('categories', 'public');
        $category->image = $path;
    }

    $category->save();

    return response()->json($category);
}

}
