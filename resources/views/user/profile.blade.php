@extends('layouts.admin_app')

@section('content')
    <div class="container d-flex justify-content-center align-items-center vh-95">
        <div class="card p-4 shadow-lg" style="width: 350px;">
            <div class="text-center">
                {{-- <img src="https://via.placeholder.com/100" class="rounded-circle mb-3" alt="Profile Picture"> --}}
                <h3 id="name">{{ Auth::user()->name }} </h3>
                <p id="email" class="text-muted">{{ Auth::user()->email }}</p>
                <span id="role" class="badge bg-primary">{{ Auth::user()->roles->pluck('name') ?? 'hacker' }}</span>
            </div>
        </div>
    </div>
@endsection
