@extends('layouts.admin_app')

@section('content')
    <div class="container mt-4 p-4" style="background: #e8e5f3;border-radius:20px;">

        <h3 class="mt-3">Edit</h3>


        <form method="POST" action="{{ route('userUpdate', $user->id) }}">
            @csrf
            @method('PUT')
            <div class= "col-md-6 mb-3">
                <label for="name">Name</label>
                <input type="text" class="form-control" value="{{ $user->name }}" id="name" name="name"
                    placeholder="Name">
            </div>

            <div class=" col-md-6 mb-3">
                <label for="contact">Email</label>
                <input type="email" class="form-control" value="{{ $user->email }}" id="contact" name="email"
                    placeholder="Email">
            </div>

            <div class= "col-md-6 mb-3">
                <label for="father_name">Password</label>
                <input type="password" class="form-control" value="{{ $user->password }}" id="father_name" name="password"
                    placeholder="Password">
            </div>

            <div class=" col-md-6 mb-3">
                <label for="province">Role</label>
                <select class="form-control" id="province" name="role">
                    <option value="">Select Your Role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                            {{ $role->name }}</option>
                    @endforeach

                </select>
            </div>

            <button type="submit" class="btn btn-secondary">Update</button>
        </form>
    </div>
@endsection
