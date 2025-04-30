@extends('layouts.app')

@section('contents')
    <div class="container " style="background-color: #e5ecf3; padding: 20px; border-radius: 8px; margin-top: 30px; ">

        <h3>LOGIN </h3>

        <form method="POST" action="{{ route('loginUser') }}">
            @csrf

            <div class="form-row">
                <div class="form-group col-md-7">
                    <label for="contact">Email</label>
                    <input type="email" class="form-control" id="contact" name="email" placeholder="Email">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-7">
                    <label for="father_name">Password</label>
                    <input type="password" class="form-control" id="father_name" name="password" placeholder="Password">
                </div>
            </div>



            <div class="form-row">
                <div class="form-group col-md-6">
                    <button type="submit" class="btn btn-primary mt-3">LOGIN</button>
                </div>
            </div>
            <a href="{{ url('/auth/google') }}" class="btn btn-danger">Login with Google</a>
            <a href="{{ url('/auth/facebook') }}" class="btn btn-primary">Login with Facebook</a>

            <p class="mt-3 ">Not have account <a href="{{ route('register') }}">register</a></p>
        </form>
    </div>
@endsection
