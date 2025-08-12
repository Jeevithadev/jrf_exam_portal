@extends('layouts.app')

@section('content')


    <div class="container">
        <div class="main-card shadow-sm">
            <h2 class="text-center text-primary">Application For JRF Exam 2025</h2>
            <p class="text-center highlight">
                The Application Portal opens from 30<sup>th</sup> May, 2025 to 21<sup>st</sup> June, 2025
            </p>
            <p>Please read the information and instructions given below carefully.</p>

            <hr>

            <h5 class="fw-bold" id="info">Important Information Related to Application registration:</h5>
            <p class="text-dark">
                Please read carefully the Notification of JRF Exam 2025 before you start Register. <a href="{{ asset('pdf/jrf_adv.pdf') }}">JRF Notification</a>
                
            </p>

            <ul>
                <li>Candidates can login with the Email ID and Password to access the application form.</li>
                <li>The following information cannot be changed after registration: Name, Date of Birth, Category, Gender, Email Id, Mobile etc.</li>
                <li>Name and Date of Birth should be as per the SSC Certificate.</li>
            </ul>

            @if (Route::has('login'))
                <div class="mt-4 text-center">
                    @auth
                        <a href="{{ route('student.form.show') }}" class="btn btn-success">User Form</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary me-2">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-success">Register</a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </div>

@endsection
