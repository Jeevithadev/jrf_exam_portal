<div class="card">
    <div class="card-header bg-primary text-white">
        <h5>Application Preview</h5>
    </div>
    <div class="card-body">

        @if (!$personalDetail || !$educationDetail || !$addressDetail || !$uploadDetail || !$uploadDetail->photo || !$uploadDetail->signature || !$uploadDetail->degree_certificate)
            <p class="text-danger">No data available to preview. Please complete all steps.</p>
        @else
            <h5 class="mb-3 p-2 bg-warning rounded">1. Personal Information</h5>
            <table class="table table-bordered">
                <tr>
                    <th>Name</th>
                    <td>{{ $user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Gender</th>
                    <td>{{ $user->gender ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Date of Birth</th>
                    <td>{{ $user->date_of_birth ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Category</th>
                    <td>{{ $user->category ?? '-' }}</td>
                </tr>
                <tr>
                    <th>PWD</th>
                    <td>{{ $user->pwd ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Mobile</th>
                    <td>{{ $user->mobile ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $user->email ?? '-' }}</td>
                </tr>
                <!--<tr>
                    <th>Email Verified</th>
                    <td>
                        @if ($user->is_verified)
                            <span class="text-success">Yes</span>
                        @else
                            <span class="text-danger">No</span>
                        @endif
                    </td>
                </tr>-->
                <tr>
                    <th>Applied For Category</th>
                    <td>{{ $personalDetail->applied_for_category ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Qualification</th>
                    <td>{{ $personalDetail->qualification ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Fellowship</th>
                    <td>{{ $personalDetail->fellowship ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Father Name</th>
                    <td>{{ $personalDetail->father_name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Mother Name</th>
                    <td>{{ $personalDetail->mother_name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Marital Status</th>
                    <td>{{ $personalDetail->marital_status ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Religion</th>
                    <td>{{ $personalDetail->religion ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Mother Tongue</th>
                    <td>{{ $personalDetail->mother_tongue ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nationality</th>
                    <td>{{ $personalDetail->nationality ?? '-' }}</td>
                </tr>
            </table>

            <h5 class="mb-3 mt-4 p-2 bg-warning rounded">2. Education Details</h5>
            @if ($educationDetail->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Degree</th>
                            <th>Discipline</th>
                            <th>Ancillary Subject</th>
                            <th>Institute</th>
                            <th>Board/University</th>
                            <th>Passing</th>
                            <th>Aggregate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($educationDetail as $education)
                            <tr>
                                <td>{{ $education->degree ?? '-' }}</td>
                                <td>{{ $education->discipline ?? '-' }}</td>
                                <td>{{ $education->ancillary_subject ?? '-' }}</td>
                                <td>{{ $education->institute ?? '-' }}</td>
                                <td>{{ $education->board_university ?? '-' }}</td>
                                <td>{{ $education->passing_month_year ?? '-' }}</td>
                                <td>{{ $education->aggregate ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            @else
                <p>No education details available.</p>
            @endif

            @if($gateDetail && ($gateDetail->has_gate_score || $gateDetail->has_ugc_score || $gateDetail->has_jest_score))
            @if($gateDetail->has_gate_score === 1)
        <h5 class="mb-3 mt-4 p-2 bg-warning rounded">Gate Score Details</h5>
        <table class="table table-bordered">
                <tr>
                    <th>Gate Score</th>
                    <td>{{ $gateDetail->gate_marks }}</td>
                </tr>
                <tr>
                    <th>Gate valid upto</th>
                    <td>{{ $gateDetail->gate_year }}</td>
                </tr>
                    <th>Gate Subject</th>
                    <td>{{ $gateDetail->gate_subject }}</td>
                </tr>
        </table>
        @endif
        @if($gateDetail->has_ugc_score === 1)
        <h5 class="mb-3 mt-4 p-2 bg-warning rounded">UGC Score Details</h5>
        <table class="table table-bordered">
        <tr>
                    <th>UGC Fellowship/Lectureship</th>
                    <td>{{ $gateDetail->ugc_fellowship }}</td>
                </tr>
                <tr>
                    <th>UGC Score</th>
                    <td>{{ $gateDetail->ugc_marks }}</td>
                </tr>
                <tr>
                    <th>UGC valid upto</th>
                    <td>{{ $gateDetail->ugc_year }}</td>
                </tr>
        </table>
        @endif
        @if($gateDetail->has_jest_score === 1)
        <h5 class="mb-3 mt-4 p-2 bg-warning rounded">JEST Score Details</h5>
        <table class="table table-bordered">
                <tr>
                    <th>JEST Score</th>
                    <td>{{ $gateDetail->jest_marks }}</td>
                </tr>
                <tr>
                    <th>JEST valid upto</th>
                    <td>{{ $gateDetail->jest_year }}</td>
                </tr>
        </table>
        @endif
        @endif

            <h5 class="mb-3 mt-4 p-2 bg-warning rounded">3. Experience Details</h5>
            @if ($experienceDetail->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Employer Name</th>
                            <th>Organization Type</th>
                            <th>Post Held</th>
                            <th>Total Experience</th>
                            <th>Nature of Duties</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($experienceDetail as $experience)
                            <tr>
                                <td>{{ $experience->employer_name ?? '-' }}</td>
                                <td>{{ $experience->organization_type ?? '-' }}</td>
                                <td>{{ $experience->post_held ?? '-' }}</td>
                                <td>{{ $experience->total_experience ?? '-' }}</td>
                                <td>{{ $experience->nature_of_duties ?? '-' }}</td>
                        @endforeach
                    </tbody>
                </table>
                </div>
            @else
                <p>No experience details.</p>
            @endif

            <h5 class="mb-3 mt-4 p-2 bg-warning rounded">4. Address Details</h5>
            @if ($addressDetail)
                <div class="row">
                    <div class="col-md-6">
                        <h6>Correspondence Address</h6>
                        <table class="table table-bordered">
                            <tr>
                                <th>Address Line 1</th>
                                <td>{{ $addressDetail->correspondence_address_line_1 ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Address Line 2</th>
                                <td>{{ $addressDetail->correspondence_address_line_2 ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>City</th>
                                <td>{{ $addressDetail->correspondence_city ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>State</th>
                                <td>{{ $addressDetail->correspondence_state ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Pin Code</th>
                                <td>{{ $addressDetail->correspondence_pin_code ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Country</th>
                                <td>{{ $addressDetail->correspondence_country ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Permanent Address</h6>
                        <table class="table table-bordered">
                            <tr>
                                <th>Address Line 1</th>
                                <td>{{ $addressDetail->permanent_address_line_1 ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Address Line 2</th>
                                <td>{{ $addressDetail->permanent_address_line_2 ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>City</th>
                                <td>{{ $addressDetail->permanent_city ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>State</th>
                                <td>{{ $addressDetail->permanent_state ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Pin Code</th>
                                <td>{{ $addressDetail->permanent_pin_code ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Country</th>
                                <td>{{ $addressDetail->permanent_country ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            @else
                <p>No address details available.</p>
            @endif

            <h5 class="mb-3 mt-4 p-2 bg-warning rounded">5. Uploaded Documents</h5>
            <ul>
                <li class="mb-3">Photo: <img src="{{ asset('storage/' . ($uploadDetail->photo ?? '')) }}" alt="Photo" style="max-width: 200px; max-height: 200px;"></li>
                <li class="mb-3">Signature: <img src="{{ asset('storage/' . ($uploadDetail->signature ?? '')) }}" alt="Signature" style="max-width: 150px; max-height: 50px;"></li>
                <li class="mb-3">SSLC Certificate:
                    @if ($uploadDetail && $uploadDetail->sslc_certificate)
                        <embed src="{{ asset('storage/' . $uploadDetail->sslc_certificate) }}" type="application/pdf" width="100%" height="400px">
                    @else
                        No SSLC Certificate uploaded.
                    @endif
                </li>
                <li class="mb-3">HSC Certificate:
                    @if ($uploadDetail && $uploadDetail->hsc_certificate)
                        <embed src="{{ asset('storage/' . $uploadDetail->hsc_certificate) }}" type="application/pdf" width="100%" height="400px">
                    @else
                        No HSC Certificate uploaded.
                    @endif
                </li>
                <li class="mb-3">Degree Certificate:
                    @if ($uploadDetail && $uploadDetail->degree_certificate)
                        <embed src="{{ asset('storage/' . $uploadDetail->degree_certificate) }}" type="application/pdf" width="100%" height="400px">
                    @else
                        No Degree Certificate uploaded.
                    @endif
                </li>
            </ul>

            <form action="{{ route('student.form.save', ['step' => $step]) }}" method="POST" onsubmit="return confirm('Are you sure to submit? You cannot edit after final submission.')">
                @csrf

                <div class="row mb-4 mt-4">
                    <div class="col-md-4">
                        <label for="exam_center_1" class="form-label">Exam Centre Preference <span class="text-danger">*</span></label>
                        <select class="form-select" name="exam_center_1" id="exam_center_1" required>
                            <option value="">Select</option>
                            @foreach(['Bhubaneswar','Chennai', 'Guwahati', 'Hyderabad', 'Indore','Kolkata','Kudankulam','Mumbai','New Delhi'] as $center)
                            <option value="{{ $center }}" {{ old('exam_center_1', $personalDetail->exam_center_1 ?? '') == $center ? 'selected' : '' }}>{{ $center }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!--<div class="col-md-4">
                        <label for="exam_center_3" class="form-label">Exam Center Preference 3 <span class="text-danger">*</span></label>
                        <select class="form-select" name="exam_center_3" id="exam_center_3" required>
                            <option value="">Select</option>
                            @foreach(['Ahmedabad','Bhubaneswar','Chennai','Delhi','Hyderabad','Kolkata','Kudankulam','Mumbai'] as $center)
                            <option value="{{ $center }}" {{ old('exam_center_3', $personalDetail->exam_center_3 ?? '') == $center ? 'selected' : '' }}>{{ $center }}</option>
                            @endforeach
                        </select>
                    </div>-->
                </div>

                <div class="form-check mt-4">
                    <input type="checkbox" class="form-check-input" id="declaration" name="declaration" required {{ $declarationSaved ? 'checked' : '' }}>
                    <label class="form-check-label" for="declaration">
                        I hereby declare that the details given by me are true and correct to the best of my knowledge.
                    </label>
                </div>

                <div class="col-md-12 d-flex justify-content-between p-3">
                    <a href="{{ route('student.form.show', 'uploads') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-success">Final Submit</button>
                </div>
            </form>
        @endif
    </div>
</div>
<!--<script>
document.addEventListener('DOMContentLoaded', function () {
    const selects = ['exam_center_1', 'exam_center_2', 'exam_center_3'].map(id => document.getElementById(id));

    selects.forEach(select => {
        select.addEventListener('change', () => {
            const values = selects.map(s => s.value).filter(v => v !== '');
            const duplicates = values.filter((v, i, arr) => arr.indexOf(v) !== i);

            if (duplicates.length > 0) {
                alert('Each exam center preference must be unique.');
                select.value = '';
            }
        });
    });
});
</script>-->