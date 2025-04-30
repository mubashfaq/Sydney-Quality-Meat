<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index(Request $request)
    {
        $products = Product::latest()->take(4)->get();
        $categories = Category::with('products')->get();
        return view('main.index', compact('products', 'categories'));
    }


    public function shop(Request $request)
    {
        $category = $request->query('category');
        $categories = Category::all();

        if ($category) {
            $products = Product::whereHas('category', function ($query) use ($category) {
                $query->where('category_name', $category);
            })->paginate(9);
        } else {
            $products = Product::paginate(4);
        }
        return view('main.shop', compact('products', 'categories'));
    }

    public function detail($id)
    {
        $product = Product::findOrFail($id);
        return view('main.detail', compact('product'));
    }



    public function show()
    {
        $products = Product::with('category')->orderBy('id')->paginate(5);
        return view('product.product_list', compact('products'));
    }
    public function create()
    {
        $category = Category::all();
        return view('product.product', compact('category'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:products',
            'slug' => 'required|unique:products',
            'price' => 'required',
            'weight' => 'required',
            'category_id' => 'required',
            'description' => 'nullable',
            'image' => 'required|image|max:3000',
            'images.*' => 'image|max:3000'
        ]);

        // Upload single image
        $imagePath = $request->file('image')->store('images', 'public');

        $product = Product::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'price' => $request->price,
            'stock' => $request->stock,
            'weight' => $request->weight,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        // Upload multiple images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('images/multiple', 'public');

                // Save each image in product_images table
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path
                ]);
            }
        }

        return redirect()->route('product')->with('success', 'Product created successfully');
    }

    public function edit($id)
    {
        $product = Product::find($id);
        $category = Category::all();
        return view('product.product_edit', compact('product', 'category'));
    }


    // Stock update
    public function updateStock(Request $request)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'stock' => 'required|in:in_stock,out_of_stock',
        ]);

        // Retrieve the product and update its stock status
        $product = Product::findOrFail($validated['product_id']);
        $product->stock = $validated['stock'];
        $product->save();

        // Return JSON response with the updated stock value
        return response()->json([
            'success' => true,
            'stock' => $product->stock,
            'message' => 'Stock updated successfully.'
        ]);
    }



    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if ($product) {
            $validated = $request->validate([
                'name' => 'required|unique:products,name,' . $id,
                'slug' => 'required|unique:products,slug,' . $id,
                'price' => 'required',
                'weight' => 'required',
                'category_id' => 'required',
                'description' => 'nullable',
                'image' => 'nullable|image|max:3000',
                'images.*' => 'image|max:3000'
            ]);

            $product->name = $request->name;
            $product->slug = $request->slug;
            $product->price = $request->price;
            $product->stock = $request->stock;
            $product->weight = $request->weight;
            $product->category_id = $request->category_id;
            $product->description = $request->description;

            // Update main image
            if ($request->hasFile('image')) {
                $mainImagePath = public_path('storage/') . $product->image;
                if (file_exists($mainImagePath)) {
                    unlink($mainImagePath);
                }
                $imagePath = $request->file('image')->store('images', 'public');
                $product->image = $imagePath;
            }

            // Update multiple images
            if ($request->hasFile('images')) {
                foreach ($product->images as $image) {
                    $multipleImagePath = public_path('storage/') . $image->image_path;
                    if (file_exists($multipleImagePath)) {
                        unlink($multipleImagePath);
                    }
                    $image->delete();
                }

                foreach ($request->file('images') as $file) {
                    $path = $file->store('images/multiple', 'public');

                    // Save each image in product_images table
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path
                    ]);
                }
            }

            $product->save();
            return redirect()->route('product')->with('success', 'Product updated successfully');
        }
        return redirect()->route('product')->with('error', 'Product not found');
    }


    public function delete($id)
    {
        $product = Product::find($id);
        if ($product) {
            $mainImagePath = public_path('storage/') . $product->image;
            if (file_exists($mainImagePath)) {
                unlink($mainImagePath);
            }

            // Loop through each multiple image and delete from storage
            foreach ($product->images as $image) {
                $multipleImagePath = public_path('storage/') . $image->image_path;
                if (file_exists($multipleImagePath)) {
                    unlink($multipleImagePath);
                }
            }

            $product->delete();

            return redirect()->route('product')->with('success', 'Product and its images deleted successfully');
        }
        return redirect()->route('product')->with('error', 'Product not found');
    }

}
