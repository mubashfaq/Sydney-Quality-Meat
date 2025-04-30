<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function category()
    {
        $category = Category::all();
        return view('product.category', compact('category'));
    }

    public function create()
    {
        return view('product.categoryCreate');
    }

    public function store(Request $request)
    {

        $validate = $request->validate([
            'category_name' => 'required|string|max:255'
        ]);

        Category::create([
            'category_name' => $request->category_name
        ]);

        return redirect()->route('category')->with('success', 'Category created successfully');
    }

    public function destroy($id)
    {
        Category::where('id', $id)->delete();
        return redirect()->route('category')->with('success', 'Category deleted successfully');
    }

    public function edit($id)
    {
        $category = Category::where('id', $id)->first();
        return view('product.categoryEdit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $validate = $request->validate([
            'category_name' => 'required|string|max:255',
        ]);
        Category::where('id', $id)->update([
            'category_name' => $request->category_name,
        ]);
        return redirect()->route('category');
    }
}
