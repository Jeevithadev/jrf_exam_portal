@extends('layouts.app')
@php
    use Illuminate\Support\Facades\Route;
@endphp
@section('content')
@if (session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif

@if (session('error'))
    <script>
        alert("{{ session('error') }}");
    </script>
@endif
@if ($errors->has('email'))
    <script>
        alert("These credentials do not match our records.");
    </script>
@endif
@if ($errors->has('password'))
    <script>
        alert("These credentials do not match our records");
    </script>
@endif
@if ($errors->has('captcha'))
    <script>
        //alert("{{ __('validation.captcha') }}");
        alert("The captcha is incorrect.");
    </script>
@endif
<div class="container mt-5">
    <div class="row justify-content-center">
    <div class="col-md-5 bg-light rounded p-0">
        <div class="text-white text-center py-3 rounded-top" style="background-color: #023e8a">
            <h3 class="mb-0 fw-bold">Login</h3>
        </div>

            <!--@if (session('status'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif-->
            

            <form method="POST" action="{{ route('login') }}" class="m-3">
                @csrf
                <div class="mb-3">
        <label class="form-label fw-bold">Email:</label>
        <div class="input-group">
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        @error('email')
        <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Password:</label>
        <div class="input-group">
        <input type="password" name="password" class="form-control" value="{{ old('password') }}" required>
        </div>
        @error('password')
        <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
    <label class="form-label fw-bold">Captcha:</label>
    <div class="captcha d-flex align-items-center">
        <span class="captcha-image">{!! captcha_img('easy') !!}</span>
        <button type="button" class="btn btn-sm btn-outline-secondary refresh-captcha ms-2">
        <i class="bi bi-repeat"></i>
    </button>
    </div>
    <input type="text" name="captcha" class="form-control mt-2 mb-4" required>
    <!--@error('captcha')
    <div class="text-danger small">{{ $message }}</div>
    @enderror-->
</div>

               <!-- <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>-->

                <button type="submit" class="btn btn-primary w-100">Login</button>

                
                @if (Route::has('password.request'))
                <div class="d-flex justify-content-end mt-2">
    <a href="{{ route('password.request') }}" class="small text-primary">
        Forgot password?
    </a>
</div>
@endif


                <p class="mt-3 text-center">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
            </form>
        </div>
    </div>
</div>

<!--<script>
    document.addEventListener('DOMContentLoaded', function () {
        const refreshBtn = document.querySelector('.refresh-captcha');
        const captchaImage = document.querySelector('.captcha-image');

        refreshBtn.addEventListener('click', function () {
            fetch('/refresh-captcha')
                .then(response => response.json())
                .then(data => {
                    captchaImage.innerHTML = data.captcha;
                });
        });
    });
</script>-->
<script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const refreshBtn = document.querySelector('.refresh-captcha');
        const captchaImage = document.querySelector('.captcha-image');
        const loginForm = document.querySelector('form');
        const captchaErrorElement = document.querySelector('.text-danger.small'); // Select the captcha error div

        refreshBtn.addEventListener('click', function () {
            fetch('/refresh-captcha')
                .then(response => response.json())
                .then(data => {
                    captchaImage.innerHTML = data.captcha;
                });
        });
        document.querySelector('input[name="captcha"]').addEventListener('input', function () {
    const errorElement = document.querySelector('.text-danger.small');
    if (errorElement) {
        errorElement.remove(); // Remove the error message
    }
});

    });
    $(document).ready(function() {
        $('#email').on('input', function() {
            $(this).val($(this).val().toLowerCase());
        });
    });


</script>

@endsection
