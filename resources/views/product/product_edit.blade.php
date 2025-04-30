@extends('layouts.admin_app')

@section('content')
    <div class="container mt-4 p-4" style="background: #e8e5f3; border-radius:20px;">
        <h3 class="mt-3">Edit form</h3>

        <form method="POST" action="{{ route('productUpdate', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Title & Slug -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" value="{{ $product->name }}" id="name" name="name"
                        required placeholder="Name">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="slug">Slug <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" value="{{ $product->slug }}" id="slug" name="slug"
                        required placeholder="Slug">
                </div>
            </div>

            <!-- Category (shown first as requested) -->
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="category">Category <span class="text-danger">*</span></label>
                    <select class="form-control" id="category" name="category_id" required>
                        <option value="">Select Category</option>
                        @foreach ($category as $cate)
                            <option value="{{ $cate->id }}" {{ $cate->id == $product->category_id ? 'selected' : '' }}>
                                {{ $cate->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="stock">Stock Status</label>
                    <select class="form-control" id="stock" name="stock">
                        <option value="in_stock" {{ $product->stock == 'in_stock' ? 'selected' : '' }}>IN STOCK</option>
                        <option value="out_of_stock" {{ $product->stock == 'out_of_stock' ? 'selected' : '' }}>OUT OF STOCK
                        </option>
                    </select>

                </div>
                <div class="col-md-6 mb-3">
                    <label for="weight">Weight<span class="text-danger">*</span></label>
                    <input type="number" value="{{ $product->weight }}" class="form-control" id="weight" name="weight"
                        required>
                </div>
            </div>

            <!-- Price -->
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="price">Price <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" value="{{ $product->price }}" id="price" name="price"
                        required placeholder="Price">
                </div>
            </div>

            <!-- Main & Multiple Images -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="image">Main Image <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" id="image" name="image" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="images">Multiple Images <span class="text-danger">*</span></label>
                    <input type="file" multiple class="form-control" id="images" name="images[]" required>
                </div>
            </div>

            <!-- Description -->
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" placeholder="Description">{{ $product->description }}</textarea>
                </div>
            </div>

            <!-- Submit -->
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary mt-3">Update Product</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('name').addEventListener('input', function() {
            let name = this.value;
            let slug = name.toLowerCase().trim()
                .replace(/[^a-z0-9\s-]/g, '') // Remove special characters
                .replace(/\s+/g, '-') // Replace spaces with dashes
                .replace(/-+/g, '-'); // Remove multiple dashes
            document.getElementById('slug').value = slug;
        });
    </script>
@endsection
