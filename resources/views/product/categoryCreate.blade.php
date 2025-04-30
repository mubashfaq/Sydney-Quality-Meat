@extends('layouts.admin_app')

@section('content')
    <div class="container mt-4 p-4" style="background: #e8e5f3;border-radius:20px;">

        <h3 class="mt-3">Add a Category</h3>


        <form method="POST" action="{{ route('categoryInsert') }}">
            @csrf
            <div class="col-md-6 mb-3">
                <label for="name">Category</label>
                <input type="text" class="form-control" id="name" name="category_name" placeholder="Category">
            </div>


                <button type="submit" class="btn btn-primary mt-3">Add Category</button>
        </form>
    </div>
@endsection
