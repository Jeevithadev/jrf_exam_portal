@extends('layouts.app')

@section('content')
@php
    use Carbon\Carbon;
@endphp
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5 bg-light rounded">
            <h3 class="text-center mb-4 fw-bold">Confirm Your Details</h3>

    <form method="POST" action="{{ route('confirm.registration') }}">
        @csrf
        <input type="hidden" name="user_id" value="{{ $user->id }}">

        <div class="mb-3">
            <label>Name</label>
            <input name="name" class="form-control" id="name" value="{{ old('name', $user->name) }}" required>
            @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
        </div>

        <div class="mb-3">
    <label>Gender</label>
    <select name="gender" class="form-select" required>
        <option value="">Select Gender</option>
        <option value="Male" {{ (old('gender', $user->gender) == 'Male') ? 'selected' : '' }}>Male</option>
        <option value="Female" {{ (old('gender', $user->gender) == 'Female') ? 'selected' : '' }}>Female</option>
        <option value="Others" {{ (old('gender', $user->gender) == 'Others') ? 'selected' : '' }}>Others</option>
    </select>
    @error('gender')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
</div>

@php
                    $fixedDate = Carbon::createFromFormat('d/m/Y', '22/06/2025');
                    $minDate = $fixedDate->copy()->subYears(43)->format('Y-m-d');
                    $maxDate = now()->subYears(18)->format('Y-m-d');
@endphp

<div class="mb-3">
    <label>Date of Birth</label>
    <input name="date_of_birth" type="date" class="form-control @error('date_of_birth') is-invalid @enderror" min="{{ $minDate }}"
    max="{{ $maxDate }}" value="{{ old('date_of_birth', $user->date_of_birth) }}" required>
    @error('date_of_birth')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label>Category</label>
    <select name="category" class="form-select" required>
        <option value="">Select Category</option>
        <option value="General" {{ old('category', $user->category) == 'General' ? 'selected' : '' }}>General</option>
        <option value="OBC" {{ old('category', $user->category) == 'OBC' ? 'selected' : '' }}>OBC</option>
        <option value="SC" {{ old('category', $user->category) == 'SC' ? 'selected' : '' }}>SC</option>
        <option value="ST" {{ old('category', $user->category) == 'ST' ? 'selected' : '' }}>ST</option>
    </select>
    @error('category')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
</div>

<div class="mb-3">
<label class="form-label d-block">Person with 40% Disability (PwD)<span class="text-danger">*</span></label>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="pwd" id="pwd_yes" value="Yes" {{ old('pwd', $user->pwd) == 'Yes' ? 'checked' : '' }}>
            <label class="form-check-label" for="pwd_yes">Yes</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="pwd" id="pwd_no" value="No" {{ old('pwd', $user->pwd) == 'No' ? 'checked' : '' }}>
            <label class="form-check-label" for="pwd_no">No</label>
        </div>
        @error('pwd')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
</div>


        <div class="mb-3">
            <label>Mobile</label>
            <input name="mobile" class="form-control" id="mobile" oninput="this.value = this.value.slice(0,10)" value="{{ old('mobile', $user->mobile) }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input name="email" class="form-control" value="{{ old('email', $user->email) }}" readonly>
        </div>

        <div class="d-flex justify-content-center mb-3">
        <button type="submit" class="btn btn-primary">Confirm & Register</button>
        </div>
    </form>
</div>
</div>
</div>
@endsection
<script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
<script>   

$(document).ready(function () {

    
// 10 digit mobile number
$('#mobile').on('blur', function() {
                let mobile = $(this).val().trim();
                let mobileRegex = /^\d{10}$/;
                if (!mobileRegex.test(mobile)) {
                    alert('Please enter a valid 10-digit mobile number.');
                    // Optionally clear the input field if you want the user to re-enter
                    $(this).val('');
                }
                // You can add an 'else' block here if you want to do something when the format is valid
            });

            // Allow only letters and spaces for names
    $('#name').on('input', function () {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
    });
            //only numbers
    $('#mobile').on('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '');
});


    // Inject dob-error span if not present
    if (!$('#dob-error').length) {
        $('input[name="date_of_birth"]').after('<div id="dob-error" class="text-danger small mt-1"></div>');
    }

    // Listen to changes and validate DOB
    $('select[name="category"], input[name="pwd"], input[name="date_of_birth"]').on('change', validateDOB);

    // Prevent form submission if DOB is invalid
    $('form').on('submit', function (e) {
        if (!validateDOB()) {
            e.preventDefault();
        }
    });
});

function calculateAge(dob) {
    const today = new Date();
    const birthDate = new Date(dob);
    let age = today.getFullYear() - birthDate.getFullYear();
    const m = today.getMonth() - birthDate.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    return age;
}

function getPwdValue() {
    return $('input[name="pwd"]:checked').val() || '';
}

function validateDOB() {
    const category = $('select[name="category"]').val();
    const pwd = getPwdValue();
    const dobVal = $('input[name="date_of_birth"]').val();
    const errorSpan = $('#dob-error');
    errorSpan.text(''); // Clear previous errors

    if (!dobVal || !category) return true;

    const age = calculateAge(dobVal);

    if (age < 18) {
        const msg = "Minimum age must be 18 years.";
        errorSpan.text(msg);
        alert(msg);
        return false;
    }

    let maxAge = 28;
    switch (category) {
        case 'OBC':
            maxAge += 3;
            break;
        case 'SC':
        case 'ST':
            maxAge += 5;
            break;
    }

    if (pwd === 'Yes') {
        maxAge += 10;
    }

    if (age > maxAge) {
        const msg = `Maximum age for ${category}${pwd === 'Yes' ? ' (PwD)' : ''} is ${maxAge} years.`;
        errorSpan.text(msg);
        alert(msg);
        return false;
    }

    return true;
}

</script>
