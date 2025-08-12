<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\PersonalDetail;
use App\Models\EducationDetail;
use App\Models\GateDetail;
use App\Models\ExperienceDetail;
use App\Models\AddressDetail;
use App\Models\UploadDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class StudentController extends Controller
{
    public function show($step = null)
    {
        $allowedSteps = ['personal', 'education', 'address', 'uploads', 'finalsubmit', 'printform'];
        if ($step && !in_array($step, $allowedSteps)) {
            abort(404);
        }

        $user = auth()->user();
        // Fetch existing application data
        $personalDetail = $user->personalDetail;
        $educationDetail = $user->educationDetail()->get(); // Use get() to fetch the collection
        $experienceDetail = $user->experienceDetail()->get(); // Use get() to fetch the collection
        //$educationDetail = $user->educationDetail;
        //$experienceDetail = $user->experienceDetail;
        $gateDetail = $user->gateDetail;
        $addressDetail = $user->addressDetail;
        $uploadDetail = $user->uploadDetail;

        $educationData = $educationDetail ?? collect();
        $experienceData = $experienceDetail ?? collect();
        // Check if each section has been verified
    $personalVerified = $personalDetail ? true : false;
    $educationVerified = $educationDetail->isNotEmpty();
    //$educationVerified = $educationDetail ? true : false;
    $addressVerified = $addressDetail ? true : false;
    $uploadVerified = $uploadDetail ? true : false;

    $declarationSaved = $personalDetail && $personalDetail->declaration;

        return view('student.form', compact('step', 'user', 'personalDetail', 'educationDetail', 'experienceDetail', 'addressDetail', 'uploadDetail', 'personalVerified', 'educationVerified', 'addressVerified', 'uploadVerified', 'educationData', 'experienceData', 'declarationSaved', 'gateDetail'));
    }

    public function save(Request $request, $step)
    {
        $user = auth()->user();

        try {
            DB::beginTransaction();

            switch ($step) {
                case 'personal':
                    $validated = $request->validate([
                        'applied_for_category' => 'required|string|max:255',
                        'qualification' => 'required|string|max:255',
                        'fellowship' => 'required|string|max:255',
                        'father_name' => 'required|string|max:255',
                        'mother_name' => 'required|string|max:255',
                        'marital_status' => 'required|string',
                        'religion' => 'required|string',
                        'mother_tongue' => 'required|string',
                        'nationality' => 'required|string',
                        'exam_center_1' => 'nullable|string',
                        'declaration' => 'nullable|boolean'
                    ]);

                    if ($validated['nationality'] !== 'Indian') {
                        return back()
                            ->withErrors(['nationality' => 'Only Indian nationals are eligible.'])
                            ->withInput();
                    }

                    $personalDetail = PersonalDetail::firstOrNew(['user_id' => $user->id]);

                    $personalDetail->fill($validated);
                    $personalDetail->save();
                    session()->flash('success', 'Personal details saved successfully!');
                    break;

                        case 'education':
                            $validated = $request->validate([
                                'degrees' => 'required|array',
                                'degrees.*.degree' => 'nullable|string|max:255',
                                'degrees.*.discipline' => 'nullable|string|max:255',
                                'degrees.*.institute' => 'required|string|max:255',
                                'degrees.*.board_university' => 'required|string|max:255',
                                'degrees.*.ancillary_subject' => 'nullable|string|max:255',
                                'degrees.*.enrolment_month_year' => 'nullable|date_format:Y-m',
                                'degrees.*.passing_month_year' => 'required|date_format:Y-m',
                                'degrees.*.aggregate' => 'required|numeric|min:0|max:100',
                        
                                'has_gate_score' => 'required|boolean',
                                'gate_marks' => 'nullable|numeric',
                                'gate_year' => 'nullable|integer|digits:4|min:2020|max:' . (date('Y') + 3),
                                'gate_subject' => 'nullable|string',
                        
                                'has_ugc_score' => 'required|boolean',
                                'ugc_fellowship' => 'nullable|string',
                                'ugc_marks' => 'nullable|numeric',
                                'ugc_year' => 'nullable|integer|digits:4|min:2020|max:' . (date('Y') + 4),
                        
                                'has_jest_score' => 'required|boolean',
                                'jest_marks' => 'nullable|numeric|min:0|max:100',
                                'jest_year' => 'nullable|integer|digits:4|min:2020|max:' . (date('Y') + 1),
                            
                                'experiences' => 'nullable|array',
                                'experiences.*.employer_name' => 'nullable|string|max:255',
                                'experiences.*.organization_type' => 'nullable|string|max:255',
                                'experiences.*.post_held' => 'nullable|string|max:255',
                                'experiences.*.total_experience' => 'nullable|string|max:255',
                                'experiences.*.nature_of_duties' => 'nullable|string|max:255',
                            ]);
                                        
                            $userId = auth()->id();
                        
                            $gateData = [
                                'user_id' => $userId,
                                'has_gate_score' => $validated['has_gate_score'],
                                'gate_marks' => $validated['gate_marks'],
                                'gate_year' => $validated['gate_year'],
                                'gate_subject' => $validated['gate_subject'],
                        
                                'has_ugc_score' => $validated['has_ugc_score'],
                                'ugc_fellowship' => $validated['ugc_fellowship'],
                                'ugc_marks' => $validated['ugc_marks'],
                                'ugc_year' => $validated['ugc_year'],
                        
                                'has_jest_score' => $validated['has_jest_score'],
                                'jest_marks' => $validated['jest_marks'],
                                'jest_year' => $validated['jest_year'],
                            ];
                        
                                            
                            GateDetail::updateOrCreate(['user_id' => $userId], $gateData);
                            
                            // Optionally delete old records for the user before saving new ones
                                EducationDetail::where('user_id', $userId)->delete();

                                foreach ($validated['degrees'] as $degreeData) {
                                    $degreeData['user_id'] = $userId;
                                    EducationDetail::create($degreeData);
                                }
                        
                            // Save Experience Details (if provided)
                            ExperienceDetail::where('user_id', $userId)->delete();
                            if (!empty($validated['experiences'])) {
                                foreach ($validated['experiences'] as $experienceData) {
                                    $experienceData['user_id'] = $userId;
                                    ExperienceDetail::create($experienceData);
                                }
                            }
                        
                            session()->flash('success', 'Education and Experience details saved successfully!');
                            break;

                case 'address':
                    $request->merge([
                        'same_as_correspondence' => $request->has('same_as_correspondence'),
                    ]);
                    $validated = $request->validate([
                        'correspondence_address_line_1' => 'required|string|max:255',
                        'correspondence_address_line_2' => 'nullable|string|max:255',
                        'correspondence_city' => 'required|string|max:255',
                        'correspondence_state' => 'required|string|max:255',
                        'correspondence_pin_code' => 'required|digits:6',
                        'correspondence_country' => 'required|string|max:255',
                        'same_as_correspondence' => 'nullable|boolean',
                        'permanent_address_line_1' => 'required_without:same_as_correspondence|nullable|string|max:255',
                        'permanent_address_line_2' => 'nullable|string|max:255',
                        'permanent_city' => 'required_without:same_as_correspondence|nullable|string|max:255',
                        'permanent_state' => 'required_without:same_as_correspondence|nullable|string|max:255',
                        'permanent_pin_code' => 'required_without:same_as_correspondence|nullable|digits:6',
                        'permanent_country' => 'required_without:same_as_correspondence|nullable|string|max:255',
                    ]);

                    // Auto-fill permanent address if checkbox is checked
                    if ($validated['same_as_correspondence']) {
                        $validated['permanent_address_line_1'] = $validated['correspondence_address_line_1'];
                        $validated['permanent_address_line_2'] = $validated['correspondence_address_line_2'] ?? '';
                        $validated['permanent_city'] = $validated['correspondence_city'];
                        $validated['permanent_state'] = $validated['correspondence_state'];
                        $validated['permanent_pin_code'] = $validated['correspondence_pin_code'];
                        $validated['permanent_country'] = $validated['correspondence_country'];
                    }

                    $addressDetail = AddressDetail::firstOrNew(['user_id' => $user->id]);
                    $addressDetail->fill($validated);
                    $addressDetail->save();
                    session()->flash('success', 'Address details saved successfully!');
                    break;

                    case 'uploads':

                        $photoRule = $request->dbphoto ? 'nullable|image|mimes:jpg,jpeg,png|min:50|max:100' : 'required|image|mimes:jpg,jpeg,png|max:512';
                        $signRule = $request->dbsign ? 'nullable|image|mimes:jpg,jpeg,png|min:10|max:50' : 'required|image|mimes:jpg,jpeg,png|max:256';
                        $certificateRule = $request->dbcertificate ? 'nullable|file|mimes:pdf|min:100|max:500' : 'required|file|mimes:pdf|max:1024';
                        $sslccertificateRule = $request->sslcdbcertificate ? 'nullable|file|mimes:pdf|min:100|max:500' : 'required|file|mimes:pdf|max:1024';
                        $hsccertificateRule = $request->hscdbcertificate ? 'nullable|file|mimes:pdf|min:100|max:500' : 'required|file|mimes:pdf|max:1024';

                        $validated = $request->validate([
                            'photo' => $photoRule,
                            'signature' => $signRule,
                            'sslc_certificate' => $sslccertificateRule,
                            'hsc_certificate' => $hsccertificateRule,
                            'degree_certificate' => $certificateRule,
                        ]);
                    
                        // Save files in correct subfolders under 'uploads' inside storage/app/public
                        $userId = $user->id;

                        $uploadDetail = UploadDetail::firstOrNew(['user_id' => $user->id]);

                            // 📷 Handle photo upload
                            if ($request->hasFile('photo')) {
                                $photoFile = $request->file('photo');
                                $photoName = "{$userId}_photo." . $photoFile->getClientOriginalExtension();
                                $photoPath = "uploads/{$userId}/{$photoName}";

                                // Delete existing file if any
                                if ($uploadDetail->photo && \Storage::disk('public')->exists($uploadDetail->photo)) {
                                    \Storage::disk('public')->delete($uploadDetail->photo);
                                }

                                \Storage::disk('public')->putFileAs("uploads/{$userId}", $photoFile, $photoName);
                                $validated['photo'] = $photoPath;
                            }

                            // 🖊 Handle signature upload
                            if ($request->hasFile('signature')) {
                                $signatureFile = $request->file('signature');
                                $signatureName = "{$userId}_signature." . $signatureFile->getClientOriginalExtension();
                                $signaturePath = "uploads/{$userId}/{$signatureName}";

                                if ($uploadDetail->signature && \Storage::disk('public')->exists($uploadDetail->signature)) {
                                    \Storage::disk('public')->delete($uploadDetail->signature);
                                }

                                \Storage::disk('public')->putFileAs("uploads/{$userId}", $signatureFile, $signatureName);
                                $validated['signature'] = $signaturePath;
                            }

                            // 📄 Handle sslc certificate upload
                            if ($request->hasFile('sslc_certificate')) {
                                $sslcFile = $request->file('sslc_certificate');
                                $sslcName = "{$userId}_sslc_certificate." . $sslcFile->getClientOriginalExtension();
                                $sslcPath = "uploads/{$userId}/{$sslcName}";

                                if ($uploadDetail->sslc_certificate && \Storage::disk('public')->exists($uploadDetail->sslc_certificate)) {
                                    \Storage::disk('public')->delete($uploadDetail->sslc_certificate);
                                }

                                \Storage::disk('public')->putFileAs("uploads/{$userId}", $sslcFile, $sslcName);
                                $validated['sslc_certificate'] = $sslcPath;
                            }

                            // 📄 Handle hsc certificate upload
                            if ($request->hasFile('hsc_certificate')) {
                                $hscFile = $request->file('hsc_certificate');
                                $hscName = "{$userId}_hsc_certificate." . $hscFile->getClientOriginalExtension();
                                $hscPath = "uploads/{$userId}/{$hscName}";

                                if ($uploadDetail->hsc_certificate && \Storage::disk('public')->exists($uploadDetail->hsc_certificate)) {
                                    \Storage::disk('public')->delete($uploadDetail->hsc_certificate);
                                }

                                \Storage::disk('public')->putFileAs("uploads/{$userId}", $hscFile, $hscName);
                                $validated['hsc_certificate'] = $hscPath;
                            }

                            // 📄 Handle degree certificate upload
                            if ($request->hasFile('degree_certificate')) {
                                $degreeFile = $request->file('degree_certificate');
                                $degreeName = "{$userId}_degree_certificate." . $degreeFile->getClientOriginalExtension();
                                $degreePath = "uploads/{$userId}/{$degreeName}";

                                if ($uploadDetail->degree_certificate && \Storage::disk('public')->exists($uploadDetail->degree_certificate)) {
                                    \Storage::disk('public')->delete($uploadDetail->degree_certificate);
                                }

                                \Storage::disk('public')->putFileAs("uploads/{$userId}", $degreeFile, $degreeName);
                                $validated['degree_certificate'] = $degreePath;
                            }
                    
                        $uploadDetail->fill($validated);
                        $uploadDetail->save();
                    
                        session()->flash('success', 'Documents uploaded and saved successfully!');
                        break;
                        
                        case 'finalsubmit':

                            $validated = $request->validate([
                                'exam_center_1' => 'required|string|max:255',
                                'declaration' => 'required|accepted',
                            ]);
                            
                            // Ensure all sections are completed
                                if (
                                    !$user->personalDetail ||
                                    !$user->educationDetail()->exists() ||
                                    !$user->addressDetail ||
                                    !$user->uploadDetail
                                ) {
                                    return redirect()->route('student.form.show', 'finalsubmit')
                                        ->with('error', 'Please ensure all sections of the form are complete before final submission.');
                                }

                                // Save exam centers and declaration
                                $user->personalDetail()->update([
                                    'exam_center_1' => $validated['exam_center_1'],
                                    'declaration'   => true,
                                ]);

                                session()->flash('success', 'Application submitted successfully. You can now print the form.');
                                // At the 'finalsubmit' send application submitted mail to user:
                                Mail::send('student.appemail', ['user' => $user], function ($message) use ($user) {
                                    $message->to($user->email)
                                            ->subject('Your Application has been Submitted -JRF Exam Portal');
                                });

                                break;

            }

            DB::commit();

            return redirect()->route('student.form.show', $this->getNextStep($step));

        } catch (\Exception $e) {
            DB::rollBack();
            $errorMessage = $e->getMessage();
            Log::error('Error saving data: ' . $errorMessage);
            return redirect()->back()->with('error', $errorMessage)->withInput();
        }
    }

    public function printApplication() // New function to show application details
    {
        $user = Auth::user();
        $personalDetail = $user->personalDetail;
        $educationDetails = $user->educationDetail()->get();
        $experienceDetails = $user->experienceDetail()->get();
        $addressDetail = $user->addressDetail;
        $uploadDetail = $user->uploadDetail;
        $gateDetail = $user->GateDetail;

        return view('student.print', compact('user', 'personalDetail', 'educationDetails', 'experienceDetails', 'addressDetail', 'uploadDetail', 'gateDetail'));
}

    private function getNextStep($current)
    {
        $steps = ['personal', 'education', 'address', 'uploads', 'finalsubmit', 'printform'];
        $index = array_search($current, $steps);
        return $steps[$index + 1] ?? 'printform';
    }

   /* public function sendApplicationEmail()
    {
        $user = Auth::user();
        $emailExists = User::where('email', $user->email)->exists();

        if ($emailExists) {
            return response()->json(['status' => 'error', 'message' => 'Email already exists'], 409);
        }
        $email = User::where('email', $user->email);
        
        Mail::send('student.appemail', function ($message) {
            $message->to('$email')
                    ->subject('JRF Application Successful');
        });
    
        //return response()->json(['status' => 'Email OTP sent']);
    }*/

}