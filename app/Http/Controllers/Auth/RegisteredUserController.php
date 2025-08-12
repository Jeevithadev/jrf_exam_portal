<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        
        $lastDateOfApplication = Carbon::parse('2025-06-22'); // Replace with your actual last date

        Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string'],
            'date_of_birth' => ['required', 'date'],
            'category' => ['required', 'string'],
            'mobile' => ['required', 'string', 'max:10', 'unique:users,mobile'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'pwd' => ['required', 'in:Yes,No'],
        ])->after(function ($validator) use ($request, $lastDateOfApplication) {
            $dateOfBirth = Carbon::parse($request->date_of_birth);
            $ageOnLastDate = $dateOfBirth->diffInYears($lastDateOfApplication);

            $category = $request->category;
            $isPwd = $request->pwd === 'Yes';

            $minAge = 18;
            $maxAge = 28;

            // Adjust max age based on category
            switch ($category) {
                case 'OBC':
                    $maxAge += 3;
                    break;
                case 'SC':
                case 'ST':
                    $maxAge += 5;
                    break;
            }

            // Add PwD relaxation
            if ($isPwd) {
                $maxAge += 10;
            }

            // Validate minimum age
            if ($ageOnLastDate < $minAge) {
                $validator->errors()->add('date_of_birth', "Not eligible. Minimum age is $minAge years as on " . $lastDateOfApplication->toDateString() . ".");
            }

            // Validate maximum age
            if ($ageOnLastDate > $maxAge) {
                $pwdText = $isPwd ? ' (PwD)' : '';
                $validator->errors()->add('date_of_birth', "Not eligible. Maximum age for $category$pwdText is $maxAge years as on " . $lastDateOfApplication->toDateString() . ".");
            }
        })->validate();
        
        
        if (!Session::get('email_verified')) {
            return back()->withErrors(['email_otp' => 'Email not verified'])->withInput();
        }
    
        /*if (!Session::get('mobile_verified')) {
            return back()->withErrors(['mobile_otp' => 'Mobile not verified'])->withInput();
        }
    
        if (!session('email_verified') || !session('mobile_verified')) {
            return redirect()->back()->withErrors(['otp' => 'Please verify both Email and Mobile OTP.']);
        }*/

        // Generate application number starting from 1001
        $maxAppNo = User::max('application_no');
        $nextAppNo = $maxAppNo ? $maxAppNo + 1 : 1001;


        $user = User::create([
            'name' => $request->name,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'category' => $request->category,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_verified' => false,
            'pwd' => $request->pwd,
            'application_no' => $nextAppNo,

        ]);

        /*// Generate application number starting from 1001
            $maxAppNo = User::max('application_no');
            $nextAppNo = $maxAppNo ? $maxAppNo + 1 : 1001;

            $user->application_no = $nextAppNo;
            $user->save();*/
     

        return redirect()->route('verify.registration', ['user_id' => $user->id]);

        /*event(new Registered($user));

        
        //Auth::login($user);
        //return redirect(route('dashboard', absolute: false));
        Auth::logout();
        Session::forget(['email_otp', 'mobile_otp', 'email_verified', 'mobile_verified']);
return redirect()->route('login')->with('status', 'Registration successful. Please log in.');*/
    }


    public function verifyRegistration($user_id)
{
    $user = User::findOrFail($user_id);

    return view('auth.verify-registration', compact('user'));
}

    public function confirmRegistration(Request $request): RedirectResponse
{
    $user = User::findOrFail($request->user_id);

    // Optionally re-validate or allow changes
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'gender' => ['required', 'string'],
        'date_of_birth' => ['required', 'date'],
        'category' => ['required', 'string'],
        'mobile' => ['required', 'string', 'max:10', "unique:users,mobile,{$user->id}"],
        'email' => ['required', 'string', 'email', 'max:255', "unique:users,email,{$user->id}"],
    ]);

    // Update user info and mark as verified
    $user->update([
        'name' => $request->name,
        'gender' => $request->gender,
        'date_of_birth' => $request->date_of_birth,
        'category' => $request->category,
        'mobile' => $request->mobile,
        'email' => $request->email,
        'is_verified' => true,
    ]);

    // Send email verification link
    //event(new Registered($user)); // this triggers the email verification notification

    // Logout and clear session
    Auth::logout();
    //Session::forget(['email_otp', 'mobile_otp', 'email_verified', 'mobile_verified']);
    Session::forget(['email_otp', 'email_verified']);

    return redirect()->route('login')->with('success', 'Registration successful. Please log in.');
}

    public function sendEmailOtp(Request $request)
    {
        $emailExists = User::where('email', $request->email)->exists();

        if ($emailExists) {
            return response()->json(['status' => 'error', 'message' => 'Email already exists'], 409);
        }
        
        $otp = rand(100000, 999999);
        session(['email_otp' => $otp]);
    
        // Log mail (or send real mail if configured)
        /*Mail::raw("Your Email OTP is: $otp", function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Your OTP for Email Verification- JRF Exam Portal');
        });*/

        Mail::send('auth.otp', ['otp' => $otp], function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Your OTP for Email Verification - JRF Exam Portal');
        });
    
        return response()->json(['status' => 'OTP email sent. Please check your Spam folder if its not in your inbox.']);
    }
    
    public function verifyEmailOtp(Request $request)
    {
        //if ($request->email_otp == session('email_otp')) {
            if ($request->email_otp == session('email_otp')) {
            session(['email_verified' => true]);
            return response()->json(['verified' => true]);
        } else {
            return response()->json(['verified' => false]);
        }
    }

/*public function sendMobileOtp(Request $request)
{
    $mobileExists = User::where('mobile', $request->email)->exists();

        if ($mobileExists) {
            return response()->json(['status' => 'error', 'message' => 'Mobile number already exists'], 409);
        }

    $otp = rand(100000, 999999);
    Session::put('mobile_otp', $otp);

    logger("Send log OTP $otp to mobile number: " . $request->mobile);

    return response()->json(['status' => 'OTP Sent to Mobile']);
}
public function verifyMobileOtp(Request $request)
{
   // if ($request->mobile_otp == session('mobile_otp')) {
        if ($request->mobile_otp == 111111) {
        session(['mobile_verified' => true]);
        return response()->json(['verified' => true]);
    } else {
        return response()->json(['verified' => false]);
    }
}*/

//check for email and mobile already exist is DB
public function checkEmailExists(Request $request) {
    $exists = User::where('email', $request->email)->exists();
    return response()->json(['exists' => $exists]);
}

public function checkMobileExists(Request $request) {
    $exists = User::where('mobile', $request->mobile)->exists();
    return response()->json(['exists' => $exists]);
}

}
