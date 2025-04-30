@extends('layouts.admin_app')

@section('content')
    <div class="container">
        <div class="text-end mb-3">
            <a href="{{ route('categoryCreate') }}" class="btn btn-success">Add New Category</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover shadow-sm">
                <thead class="table-primary">
                    <tr>
                        <th>Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($category as $cate)
                        <tr>
                            <td>{{ $cate->category_name }}</td>
                            <td class="d-flex" >
                                <a href="{{ route('categoryEdit', $cate->id) }}" class="btn btn-primary">Edit</a>
                                <form action="{{ route('categoryDelete', $cate->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

            </table>
        </div>
    </div>
@endsection
