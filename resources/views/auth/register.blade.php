@extends('layouts.app')

@section('content')
@php
    use Carbon\Carbon;
@endphp
@if ($errors->any())
    <script>
        @foreach ($errors->all() as $error)
            alert("{{ $error }}");
        @endforeach
    </script>
@endif
<div class="container mt-5">

    <div class="row justify-content-center ">
        <div class="col-md-5 bg-light rounded p-0">
            <div class="text-white text-center py-3 rounded-top" style="background-color: #023e8a">
                <h3 class="mb-0 fw-bold">Register</h3>
            </div>

           <!-- @if ($errors->any())
    <script>
        // Display the first error message in an alert box
        alert("{{ $errors->first() }}");
    </script>
@endif-->

            <form method="POST" id="register_form" action="{{ route('register') }}" class="m-3">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name<span class="text-danger">*</span><!--<small>(as per 10<sup>th</sup> cert.)</small>--></label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                        @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender<span class="text-danger">*</span></label>
                        <select name="gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Others" {{ old('gender') == 'Others' ? 'selected' : '' }}>Others</option>
                        </select>
                        @error('gender')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                <div class="col-md-12 mb-3">
        <label class="form-label d-block">Person with 40% Disability (PwD)<span class="text-danger">*</span></label>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="pwd" id="pwd_yes" value="Yes" {{ old('pwd') == 'Yes' ? 'checked' : '' }}>
            <label class="form-check-label" for="pwd_yes">Yes</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="pwd" id="pwd_no" value="No" {{ old('pwd', 'No') == 'No' ? 'checked' : '' }}>
            <label class="form-check-label" for="pwd_no">No</label>
        </div>
        @error('pwd')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    
</div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category<span class="text-danger">*</span></label>
                        <select name="category" class="form-select" id="category" required>
                            <option value="">Select Category</option>
                            <option value="General" {{ old('category') == 'General' ? 'selected' : '' }}>General</option>
                            <option value="OBC" {{ old('category') == 'OBC' ? 'selected' : '' }}>OBC</option>
                            <option value="SC" {{ old('category') == 'SC' ? 'selected' : '' }}>SC</option>
                            <option value="ST" {{ old('category') == 'ST' ? 'selected' : '' }}>ST</option>
                        </select>
                        @error('category')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    @php
                    $fixedDate = Carbon::createFromFormat('d/m/Y', '22/06/2025');
                    $minDate = $fixedDate->copy()->subYears(43)->format('Y-m-d');
                    $maxDate = now()->subYears(18)->format('Y-m-d');

    //$minDate = now()->subYears(43)->format('Y-m-d');
    //$maxDate = now()->subYears(18)->format('Y-m-d');
@endphp

<div class="col-md-6 mb-3">
    <label class="form-label">Date of Birth<span class="text-danger">*</span></label>
    <input type="date" id="date_of_birth"
           name="date_of_birth"
           class="form-control @error('date_of_birth') is-invalid @enderror"
           value="{{ old('date_of_birth') }}"
           min="{{ $minDate }}"
           max="{{ $maxDate }}"
           required>
    @error('date_of_birth')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>
                    

                </div>

                

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email<span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Enter Email" required>
                        <button type="button" id="send-email-otp" class="btn btn-primary mt-2">Send Email OTP</button>
                        <div id="email-otp-section" style="display: none;">
                            <input type="text" id="email-otp" class="form-control mt-2" placeholder="Enter Email OTP">
                            <button type="button" id="verify-email-otp" class="btn btn-success mt-2">Verify Email OTP</button>
                            <span id="email-timer" class="text-danger small ms-2"></span>
                            <div id="email-verified-message" class="text-success mt-2" style="display: none;">Email Verified ✔️</div>
                        </div>
                        @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                        @error('email_otp')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile<span class="text-danger">*</span></label>
                        <input type="text" id="mobile" name="mobile" oninput="this.value = this.value.slice(0,10)" class="form-control" value="{{ old('mobile') }}" placeholder="Enter mobile number" required>
                    </div>
                    <!--<div class="col-md-6 mb-3">
                        <label class="form-label">Mobile<span class="text-danger">*</span></label>
                        <input type="text" id="mobile" name="mobile" class="form-control" value="{{ old('mobile') }}" placeholder="Enter mobile number" required>
                        <button type="button" class="btn btn-primary mt-2" id="send-mobile-otp">Send Mobile OTP</button>
                        <div id="mobile-otp-section" style="display:none;">
                            <input type="text" id="mobile-otp" class="form-control mt-2" placeholder="Enter mobile otp">
                            <button type="button" id="verify-mobile-otp" class="btn btn-success mt-2">Verify Mobile OTP</button>
                            <span id="mobile-timer" class="text-danger small ms-2"></span>
                            <div id="mobile-verified-message" class="text-success mt-2" style="display: none;">Mobile Verified ✔️</div>
                        </div>
                        @error('mobile')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                        @error('mobile_otp')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>-->
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password<span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required>
                        @error('password')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm Password:<span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                

                <button type="submit" class="btn btn-success w-100" id="register-button">Register</button>
                <p class="mt-3 text-center">Already have an account? <a href="{{ route('login') }}">Login</a></p>
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
<script>
    $(document).ready(function() {
        const sendEmailOtpButton = $('#send-email-otp');
        const emailOtpSection = $('#email-otp-section');
        const verifyEmailOtpButton = $('#verify-email-otp');
        const emailVerifiedMessage = $('#email-verified-message');
        const emailTimerElement = $('#email-timer');

        /*const sendMobileOtpButton = $('#send-mobile-otp');
        const mobileOtpSection = $('#mobile-otp-section');
        const verifyMobileOtpButton = $('#verify-mobile-otp');
        const mobileVerifiedMessage = $('#mobile-verified-message');
        const mobileTimerElement = $('#mobile-timer');*/

        const registrationForm = $('form'); // Assuming your registration form is within a <form> tag

        let isEmailVerified = false;
        //let isMobileVerified = false;
        let emailTimeRemaining = 0;
        let emailOtpInterval = null;
        let emailOtpExpired = false;
        //let mobileTimeRemaining = 0;
        //let mobileOtpInterval = null;
        //let mobileOtpExpired = false;
        let canRegister = false; // Flag to track if all conditions for registration are met

        emailOtpSection.hide();
        //mobileOtpSection.hide();

        function startTimer(button, timerDisplay, remainingTimeVar, intervalVar, expiredVar, verifyButton, duration = 120) {
            clearInterval(window[intervalVar]);
            window[remainingTimeVar] = duration;
            button.prop('disabled', true);
            $(verifyButton).prop('disabled', false);
            window[expiredVar] = false;
            timerDisplay.text(`Retry in ${window[remainingTimeVar]}s`);

            window[intervalVar] = setInterval(() => {
                window[remainingTimeVar]--;
                timerDisplay.text(`Retry in ${window[remainingTimeVar]}s`);
                if (window[remainingTimeVar] < 0) {
                    clearInterval(window[intervalVar]);
                    button.prop('disabled', false).text('Resend OTP');
                    timerDisplay.text('OTP Expired');
                    $(verifyButton).prop('disabled', true);
                    window[expiredVar] = true;
                }
            }, 1000);
        }

        $('#email').on('input', function() {
            $(this).val($(this).val().toLowerCase());
        });

        $('#email').on('input', () => $('#send-email-otp').prop('disabled', !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($('#email').val())));

        sendEmailOtpButton.on('click', function() {
            const email = $('#email').val();

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                alert('Please enter a valid email address.');
                return;
            }

            $.ajax({
                url: '{{ route("check.email.exists") }}', // New route to check email existence
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', email: email },
                success: function(response) {
                    if (response.exists) {
                        alert('This email address is already registered.');
                        $('#email').val(''); // Clear the email input
                        canRegister = false;
                    } else {
                        // Email does not exist, proceed to send OTP
                        const verifyButtonSelector = '#verify-email-otp';
                        startTimer(sendEmailOtpButton, emailTimerElement, 'emailTimeRemaining', 'emailOtpInterval', 'emailOtpExpired', verifyButtonSelector);
                        $.ajax({
                            url: '{{ route("send.email.otp") }}',
                            method: 'POST',
                            data: { _token: '{{ csrf_token() }}', email: email },
                            success: function(otpResponse) {
                                alert(otpResponse.status);
                                $('#email-otp-section').show();
                            },
                            error: function(otpXhr) {
                                let errorMessage = 'Failed to send Email OTP.';
                                if (otpXhr.responseJSON && otpXhr.responseJSON.message) {
                                    errorMessage = otpXhr.responseJSON.message;
                                }
                                alert(errorMessage);
                                clearInterval(emailOtpInterval);
                                sendEmailOtpButton.prop('disabled', false).text('Send Email OTP');
                                emailTimerElement.text('');
                                emailTimeRemaining = 0;
                                window.emailOtpExpired = false;
                                canRegister = false;
                            }
                        });
                    }
                },
                error: function(xhr) {
                    alert('Error checking email existence.');
                    canRegister = false;
                }
            });
        });

        verifyEmailOtpButton.on('click', function() {
            const otp = $('#email-otp').val();
            if (window.emailOtpExpired) { alert('Email OTP expired.'); return; }
            $.post('{{ route("verify.email.otp") }}', { _token: '{{ csrf_token() }}', email_otp: otp })
                .done(response => {
                    if (response.verified) {
                        emailVerifiedMessage.show();
                        $(this).prop('disabled', true);
                        $('#email, #email-otp').prop('readonly', true);
                        isEmailVerified = true;
                        clearInterval(emailOtpInterval);
                        emailTimerElement.hide();
                        sendEmailOtpButton.hide();
                        //canRegister = isEmailVerified && isMobileVerified;
                        canRegister = isEmailVerified;
                    } else {
                        alert('Invalid Email OTP');
                        canRegister = false;
                    }
                });
        });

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
        /*$('#mobile').on('input', () => $('#send-mobile-otp').prop('disabled', !/^\d{10}$/.test($('#mobile').val().trim())));

        sendMobileOtpButton.on('click', function() {
            const mobile = $('#mobile').val().trim();

            if (!/^\d{10}$/.test(mobile)) {
                alert('Please enter a valid 10-digit mobile number.');
                return;
            }

            $.ajax({
                url: '{{ route("check.mobile.exists") }}', // New route to check mobile existence
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', mobile: mobile },
                success: function(response) {
                    if (response.exists) {
                        alert('This mobile number is already registered.');
                        $('#mobile').val(''); // Clear the mobile input
                        canRegister = false;
                    } else {
                        // Mobile number does not exist, proceed to send OTP
                        const verifyButtonSelector = '#verify-mobile-otp';
                        startTimer(sendMobileOtpButton, mobileTimerElement, 'mobileTimeRemaining', 'mobileOtpInterval', 'mobileOtpExpired', verifyButtonSelector);
                        $.post('{{ route("send.mobile.otp") }}', { _token: '{{ csrf_token() }}', mobile: mobile })
                            .done(otpResponse => { alert(otpResponse.status); $('#mobile-otp-section').show(); })
                            .fail(otpXhr => {
                                let errorMessage = `Failed to send Mobile OTP: ${otpXhr.responseJSON?.message || ''}`;
                                alert(errorMessage);
                                clearInterval(mobileOtpInterval);
                                sendMobileOtpButton.prop('disabled', false).text('Send Mobile OTP');
                                mobileTimerElement.text('');
                                mobileTimeRemaining = 0;
                                window.mobileOtpExpired = false;
                                canRegister = false;
                            });
                    }
                },
                error: function(xhr) {
                    alert('Error checking mobile number existence.');
                    canRegister = false;
                }
            });
        });

        verifyMobileOtpButton.on('click', function() {
            const otp = $('#mobile-otp').val();
            if (window.mobileOtpExpired) { alert('Mobile OTP expired.'); return; }
            $.post('{{ route("verify.mobile.otp") }}', { _token: '{{ csrf_token() }}', mobile_otp: otp })
                .done(response => {
                    if (response.verified) {
                        mobileVerifiedMessage.show();
                        $(this).prop('disabled', true);
                        $('#mobile, #mobile-otp').prop('readonly', true);
                        isMobileVerified = true;
                        clearInterval(mobileOtpInterval);
                        mobileTimerElement.hide();
                        sendMobileOtpButton.hide();
                        canRegister = isEmailVerified && isMobileVerified;
                    } else {
                        alert('Invalid Mobile OTP');
                        canRegister = false;
                    }
                });
        });*/

        registrationForm.on('submit', function(e) {
            //if (!isEmailVerified || !isMobileVerified || !canRegister) {
                if (!isEmailVerified) {
                e.preventDefault(); // Prevent form submission
                alert('Please verify your email before registering.');
            } else {
                // Proceed with form submission for registration
                // Your form's action attribute will handle the registration logic
            }
        });

        

    });

    // Allow only letters and spaces for names
    $('#name').on('input', function () {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
    });

            //only numbers
    $('#mobile').on('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '');
});


document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.querySelector('input[name="password"]');

    let passwordWarned = false;

    passwordInput.addEventListener('blur', function () {
        const password = passwordInput.value;
        const pattern = /^(?=.*[a-zA-Z])(?=.*\d)(?=.*[@$!%*#?&]).{8,}$/;

        if (!pattern.test(password)) {
            if (!passwordWarned) {
                alert("Password must be at least 8 characters long and include letters, numbers, and a special character.");
                passwordInput.value = ''; // clear the field
                passwordWarned = true;
            }
        } else {
            passwordWarned = false;
        }
    });

    passwordInput.addEventListener('input', function () {
        passwordWarned = false;
    });

});
$(document).ready(function () {

// Inject dob error span after the input if not present
if (!$('#dob-error').length) {
    $('input[name="date_of_birth"]').after('<div id="dob-error" class="text-danger small mt-1"></div>');
}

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
    return $('input[name="pwd"]:checked').val();
}

/*function validateDOB() {
    const category = $('select[name="category"]').val();
    const pwd = getPwdValue();
    const dobVal = $('input[name="date_of_birth"]').val();
    const errorSpan = $('#dob-error');
    errorSpan.text('');

    if (!dobVal || !category) return true;

    const age = calculateAge(dobVal);

    if (age < 18) {
        errorSpan.text("Minimum age must be 18 years.");
        return false;
    }

    let maxAge = 0;
    switch (category) {
        case 'General':
            maxAge = 28;
            break;
        case 'OBC':
            maxAge = 31;
            break;
        case 'SC':
        case 'ST':
            maxAge = 33;
            break;
    }

    if (pwd === 'Yes') {
        maxAge = 38;
    }

    if (age > maxAge) {
        errorSpan.text(`Maximum age for ${category}${pwd === 'Yes' ? ' (PwD)' : ''} is ${maxAge} years.`);
        return false;
    }

    return true;
}*/

function validateDOB() {
    const category = $('select[name="category"]').val();
    const pwd = getPwdValue();
    const dobVal = $('input[name="date_of_birth"]').val();
    const errorSpan = $('#dob-error');
    errorSpan.text('');

    if (!dobVal || !category) return true;

    const age = calculateAge(dobVal);

    if (age < 18) {
        errorSpan.text("Minimum age must be 18 years.");
        return false;
    }

    let maxAge = 28;
        
    switch (category) {
        case 'General':
            maxAge = maxAge;
            break;
        case 'OBC':
            maxAge = maxAge + 3;
            break;
        case 'SC':
        case 'ST':
            maxAge = maxAge + 5;
            break;
    }

    if (pwd === 'Yes') {
        maxAge = maxAge + 10;
    }



    if (age > maxAge) {
        errorSpan.text(`Maximum age for ${category}${pwd === 'Yes' ? ' (PwD)' : ''} is ${maxAge} years.`);
        return false;
    }

    return true;
}

// Validate on change
$('select[name="category"], input[name="pwd"], input[name="date_of_birth"]').on('change', validateDOB);

// Prevent form submission if invalid
$('form').on('submit', function (e) {
    if (!validateDOB()) {
        e.preventDefault();
    }
});

$('#register_form').on('submit', function (e) {
    const password = $('input[name="password"]').val();
    const confirmPassword = $('input[name="password_confirmation"]').val();

    if (password !== confirmPassword) {
        alert('Passwords do not match!');
        e.preventDefault(); // Stop form submission
    }
});

});




</script>

@endsection