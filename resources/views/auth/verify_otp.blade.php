@extends('layouts.app')

@section('contents')
    <div class="container">
        <h3>Email OTP Verification</h3>
        <form action="{{ route('verify-otp') }}" method="POST">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">

            <div class="form-group">
                <label for="otp">Enter OTP</label>
                <input type="text" name="otp" class="form-control" required maxlength="6"
                    placeholder="Enter 6-digit OTP">
            </div>

            <button type="submit" class="btn btn-primary mt-3">Verify OTP</button>
        </form>

        <form action="{{ route('resend-otp') }}" method="POST" class="mt-3">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <button type="submit" class="btn btn-secondary">Resend OTP</button>
        </form>


        <div class="toast-container position-fixed bottom-0 end-0 p-3">

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    @php
                        $toastType = 'error';
                        $toastMessage = $error;
                    @endphp

                    <div id="liveToast" class="toast show toast-{{ $toastType }}" role="alert" aria-live="assertive"
                        aria-atomic="true">
                        <div class="toast-header toast-{{ $toastType }}">
                            <strong class="me-auto text-white">
                                Error
                            </strong>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"
                                aria-label="Close"></button>
                        </div>
                        <div class="toast-body text-white">
                            {{ $toastMessage }}
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection
