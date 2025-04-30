@extends('layouts.admin_app')

@section('content')
    <div class="container mt-4 p-4" style="background: #e8e5f3;border-radius:20px;">

        <h3 class="mt-3">Update Category</h3>


        <form method="POST" action="{{ route('categoryUpdate', $category->id) }}">
            @csrf
            @method('PUT')
            <div class="col-md-6 mb-3">
                <label for="name">Category</label>
                <input type="text" class="form-control" value="{{ $category->category_name }}" id="name"
                    name="category_name" placeholder="Category">
            </div>


            <button type="submit" class="btn btn-success mt-3">Update Category</button>
        </form>
    </div>
@endsection
