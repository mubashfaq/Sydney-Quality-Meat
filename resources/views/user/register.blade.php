@extends('layouts.app')

@section('contents')
    <div class="container mt-4 p-4" style="background: #e8e5f3;border-radius:20px;">

        <h3 class="mt-3">Signup</h3>


        <form method="POST" action="{{ route('insertUser') }}">
            @csrf
            <div class= "col-md-6 mb-3">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Name">
            </div>

            <div class=" col-md-6 mb-3">
                <label for="contact">Email</label>
                <input type="email" class="form-control" id="contact" name="email" placeholder="Email">
            </div>

            <div class= "col-md-6 mb-3">
                <label for="father_name">Password</label>
                <input type="password" class="form-control" id="father_name" name="password" placeholder="Password">
            </div>

            <div class=" col-md-6 mb-3">
                <label for="province">Role</label>
                <select class="form-control" id="province" name="role">
                    <option value="">Select Your Role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                    @endforeach

                </select>
            </div>

            <button type="submit" class="btn btn-primary">Register</button>
        </form>
    </div>
@endsection
