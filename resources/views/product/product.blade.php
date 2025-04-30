@extends('layouts.admin_app')

@section('content')
    <div class="container mt-4 p-4" style="background: #e8e5f3; border-radius:20px;">
        <h3 class="mt-3">Add a Product</h3>

        <form method="POST" action="{{ route('insertProduct') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required placeholder="Name">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="slug">Slug <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="slug" name="slug" required placeholder="Slug">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="image">Main Image <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" id="image" name="image" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="images">Gallery Images <span class="text-danger">*</span></label>
                    <input type="file" multiple class="form-control" id="images" name="images[]" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="stock">Stock Status</label>
                    <select class="form-control" id="stock" name="stock">
                        <option value="">Stock Status</option>
                        <option value="in_stock">IN STOCK</option>
                        <option value="out_of_stock">OUT OF STOCK</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="weight">Weight<span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="weight" name="weight" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="price">Price <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="price" name="price" required placeholder="Price">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category">Category <span class="text-danger">*</span></label>
                    <select class="form-control" id="category" name="category_id" required>
                        <option value="">Select Category</option>
                        @foreach ($category as $cate)
                            <option value="{{ $cate->id }}">{{ $cate->category_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" placeholder="Description"></textarea>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary mt-3">Add Product</button>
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
