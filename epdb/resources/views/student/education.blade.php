<div class="container bg-light rounded">
    <h3 class="mb-4">Education Details</h3>
    <!--@if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif-->
    
    <form id="education_form" action="{{ route('student.form.save', ['step' => $step]) }}" method="POST">
    @csrf

    <div class="mb-3">
        <button type="button" id="add-degree" class="btn btn-primary">Add Another Degree</button>
    </div>
    <input type="hidden" id="applied_for_category" value="{{ old('applied_for_category', $personalDetail->applied_for_category ?? '') }}">
    <input type="hidden" id="userCategory" value="{{ old('category', $user->category ?? '') }}">
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Degree</th>
                    <th>Discipline</th>
                    <th>Ancillary Subject</th>
                    <th>College/Institute</th>
                    <th>Board/University</th>
                    <th>Passing Month/Year</th>
                    <th>Aggregate (%)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="education-details-container">
                @php
                    $educationData = $educationDetail && $educationDetail->isNotEmpty() ? $educationDetail : collect([
                        ['degree' => 'SSLC', 'discipline' => '', 'institute' => '', 'board_university' => '', 'ancillary_subject' => '', 'passing_month_year' => '', 'aggregate' => ''],
                        ['degree' => 'HSC', 'discipline' => '', 'institute' => '', 'board_university' => '', 'ancillary_subject' => '', 'passing_month_year' => '', 'aggregate' => ''],
                        ['degree' => '', 'discipline' => '', 'institute' => '', 'board_university' => '', 'ancillary_subject' => '', 'passing_month_year' => '', 'aggregate' => ''],
                    ]);
                    $today = now()->format('Y-m');
                @endphp

                @foreach ($educationData as $index => $degree)
                    <tr class="degree-row" data-index="{{ $index }}">
                        <td>
                            @if ($index < 2)
                                <input type="text" class="form-control" name="degrees[{{ $index }}][degree]" value="{{ old("degrees.$index.degree", $degree['degree'] ?? '') }}" data-index="{{ $index }}" readonly>
                            @else
                            <select class="form-select select-degree @error("degrees.$index.degree") is-invalid @enderror"
                                    name="degrees[{{ $index }}][degree]"
                                    data-index="{{ $index }}"
                                    data-old-value="{{ old("degrees.$index.degree", $degree['degree'] ?? '') }}"
                                    required>
                                    <option value="">Select Degree</option>
                                </select>
                                @error("degrees.$index.degree")
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                @error("degrees.$index.degree") <div class="text-danger small">{{ $message }}</div> @enderror
                            @endif
                        </td>
                        @php
                            $currentDegree = old("degrees.$index.degree", $degree['degree'] ?? '');
                            $currentDiscipline = old("degrees.$index.discipline", $degree['discipline'] ?? '');
                        @endphp

                        <td data-selected="{{ $degree['discipline'] ?? '' }}">
                            @if ($index == 0 || $currentDegree == 'SSLC')
                                <input type="text"
                                    class="form-control"
                                    id="discipline"
                                    name="degrees[{{ $index }}][discipline]"
                                    value="{{ $currentDiscipline }}"
                                    data-index="{{ $index }}"
                                    disabled>
                                    
                            @elseif ($currentDegree == 'HSC' || $currentDegree == 'B.Sc' || $currentDegree == 'M.E/M.Tech.')
                                <input type="text"
                                    class="form-control"
                                    id="discipline"
                                    name="degrees[{{ $index }}][discipline]"
                                    value="{{ $currentDiscipline }}"
                                    data-index="{{ $index }}" required>
                            @else
                            <select class="form-select discipline-select"
                                    name="degrees[{{ $index }}][discipline]"
                                    id="discipline"
                                    data-index="{{ $index }}"
                                    data-old-value="{{ $currentDiscipline }}" required>
                                <option value="">Select Discipline</option>
                                @if (!empty($degree['discipline']))
                                    <option selected value="{{ $degree['discipline'] }}">{{ $degree['discipline'] }}</option>
                                @endif
                            </select>
                            @endif
                        </td>
                        <td>@if ($index < 2)
                                <input type="text" class="form-control" name="degrees[{{ $index }}][ancillary_subject]" value="{{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') }}" data-index="{{ $index }}" disabled>
                            @else
                            <select class="form-select ancillary-select @error("degrees.$index.ancillary_subject") is-invalid @enderror" name="degrees[{{ $index }}][ancillary_subject]" required>
                                <option value="">Select ancillary</option>
                                <!--<option value="PCM" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'PCM' ? 'selected' : '' }}>PCM</option>-->
                                <option value="Chemistry" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'Chemistry' ? 'selected' : '' }}>Chemistry</option>
                                <option value="Physics" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'Physics' ? 'selected' : '' }}>Physics</option>
                                <option value="Physics, Mathematics and Chemistry" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'Physics, Mathematics and Chemistry' ? 'selected' : '' }}>Physics, Mathematics and Chemistry</option>
                                <option value="Physics and Mathematics" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'Physics and Mathematics' ? 'selected' : '' }}>Physics and Mathematics</option>
                                <option value="Chemistry and Mathematics" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'Chemistry and Mathematics' ? 'selected' : '' }}>Chemistry and Mathematics</option>
                                <option value="Mathematical Physics" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'Mathematical Physics' ? 'selected' : '' }}>Mathematical Physics</option>
                                <option value="Numerical Methods" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'Numerical Methods' ? 'selected' : '' }}>Numerical Methods</option>
                                <option value="Others" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'Others' ? 'selected' : '' }}>Others</option>
                                
                            </select>
                            @endif
                            @error("degrees.$index.ancillary_subject") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="text" id="institute" class="form-control @error("degrees.$index.institute") is-invalid @enderror" name="degrees[{{ $index }}][institute]" value="{{ old("degrees.$index.institute", $degree['institute'] ?? '') }}" required>
                            @error("degrees.$index.institute") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="text" id="board_university" class="form-control @error("degrees.$index.board_university") is-invalid @enderror" name="degrees[{{ $index }}][board_university]" value="{{ old("degrees.$index.board_university", $degree['board_university'] ?? '') }}" required>
                            @error("degrees.$index.board_university") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        
                        
                        <td>
                            <input type="month" class="form-control @error("degrees.$index.passing_month_year") is-invalid @enderror" max="{{ $today }}" name="degrees[{{ $index }}][passing_month_year]" value="{{ old("degrees.$index.passing_month_year", $degree['passing_month_year'] ?? '') }}" required>
                            @error("degrees.$index.passing_month_year") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="number" step="0.01" class="form-control @error("degrees.$index.aggregate") is-invalid @enderror" name="degrees[{{ $index }}][aggregate]" value="{{ old("degrees.$index.aggregate", $degree['aggregate'] ?? '') }}" required>
                            @error("degrees.$index.aggregate") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            @if ($index > 2)
                                <button type="button" class="btn btn-danger btn-sm remove-degree">Remove</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!--<input type="hidden" id="type" value="{{ old('type', $gateDetail->type ?? '') }}">-->
                        <div class="d-flex align-items-center mt-5 mb-4">
                        <h5 class="mb-0 me-3">Qualified in GATE: </h5>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="has_gate_score" id="gate_yes" value="1" {{ old('has_gate_score', $gateDetail->has_gate_score ?? '') == '1' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="gate_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="has_gate_score" id="gate_no" value="0" {{ old('has_gate_score', $gateDetail->has_gate_score ?? '') == '0' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="gate_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3" id="gate-score-fields" style="{{ old('has_gate_score') == '1' ? '' : 'display: none;' }}">
    <div class="row">
        <div class="col-md-4">
            <label for="gate_marks" class="form-label">GATE Score</label>
            <input type="number" step="0.01" class="form-control @error('gate_marks') is-invalid @enderror" oninput="this.value = this.value.slice(0,3)" id="gate_marks" name="gate_marks" value="{{ old('gate_marks', $gateDetail->gate_marks ?? '') }}" required>
            @error('gate_marks') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label for="gate_year" class="form-label">GATE Score Valid Upto Year</label>
            <input type="number"
                class="form-control @error('gate_year') is-invalid @enderror"
                name="gate_year"
                min="2020" max="2028"
                oninput="this.value = this.value.slice(0,4)"  {{-- limit to 4 digits --}}
                value="{{ old('gate_year', $gateDetail->gate_year ?? '') }}" required>
            @error('gate_year') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
    <label for="gate_subject" class="form-label">GATE Subject</label>
    <input type="text"
                class="form-control @error('gate_subject') is-invalid @enderror"
                name="gate_subject"
                id="gate_subject"
                pattern="[a-zA-Z\s]+"
                title="Please enter only letters and spaces."
                value="{{ old('gate_subject', $gateDetail->gate_subject ?? '') }}" required>
    @error('gate_subject') <div class="text-danger small">{{ $message }}</div> @enderror
</div>

        <!--<div class="col-md-4">
    <label for="gate_subject" class="form-label">GATE Subject</label>
    <select class="form-select @error('gate_subject') is-invalid @enderror" id="gate_subject" name="gate_subject" required>
        <option value="">Select Subject</option>
        @if (!empty($gateDetail->gate_subject))
             <option selected value="{{ old('gate_subject', $gateDetail->gate_subject ?? '') }}">{{ $gateDetail->gate_subject }}</option>
        @endif
    </select>
    @error('gate_subject') <div class="text-danger small">{{ $message }}</div> @enderror
</div>-->

            @error('type') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
</div>

                        
                        <!--UGC net-->
                        
<div class="d-flex align-items-center mt-5 mb-4">
<h5 class="mb-0 me-3">Qualified in UGC NET:</h5>
    <div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="has_ugc_score" id="ugc_yes" value="1" {{ old('has_ugc_score', $gateDetail->has_ugc_score ?? '') == '1' ? 'checked' : '' }} required>
            <label class="form-check-label" for="ugc_yes">Yes</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="has_ugc_score" id="ugc_no"  value="0" {{ old('has_ugc_score', $gateDetail->has_ugc_score ?? '') == '0' ? 'checked' : '' }}>
            <label class="form-check-label" for="ugc_no">No</label>
        </div>
    </div>
</div>
<div class="mt-3" id="ugc-score-fields" style="{{ old('has_ugc_score') == '1' ? '' : 'display: none;' }}">
    <div class="row">
            <div class="col-md-4">
            <label for="ugc_fellowship" class="form-label">Fellowship</label>
            <select class="form-select @error('ugc_fellowship') is-invalid @enderror" id="ugc_fellowship" name="ugc_fellowship">
                <option value="">Select Option</option>
                <option value="Fellowship" {{ old("ugc_fellowship", $gateDetail->ugc_fellowship ?? '') == 'Fellowship' ? 'selected' : '' }}>Fellowship</option>
                <!--<option value="Lectureship" {{ old("ugc_fellowship", $gateDetail->ugc_fellowship ?? '') == 'Lectureship' ? 'selected' : '' }}>Lectureship</option>-->
            </select>
            @error('ugc_fellowship') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label for="ugc_marks" class="form-label">UGC NET Marks</label>
            <input type="number" step="0.01" class="form-control @error('ugc_marks') is-invalid @enderror" id="ugc_marks" min="0" max="300" oninput="this.value = this.value.slice(0,3)" name="ugc_marks" value="{{ old('ugc_marks', $gateDetail->ugc_marks ?? '') }}">
            @error('ugc_marks') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label for="ugc_year" class="form-label">UGC NET Score Valid Upto Year</label>
            <input type="number" class="form-control @error('ugc_year') is-invalid @enderror" id="ugc_year" name="ugc_year" min="2020" max="9999" oninput="this.value = this.value.slice(0,4)" value="{{ old('ugc_year', $gateDetail->ugc_year ?? '') }}">
            @error('ugc_year') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
    </div>
</div>
                <!-- JEST score-->
                
<div class="d-flex align-items-center mt-5 mb-4">
<h5 class="mb-0 me-3">Qualified in JEST:</h5>
    <div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="has_jest_score" id="jest_yes" value="1" {{ old('has_jest_score', $gateDetail->has_jest_score ?? '') == '1' ? 'checked' : '' }} required>
            <label class="form-check-label" for="jest_yes">Yes</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="has_jest_score" id="jest_no" value="0" {{ old('has_jest_score', $gateDetail->has_jest_score ?? '') == '0' ? 'checked' : '' }}>
            <label class="form-check-label" for="jest_no">No</label>
        </div>
    </div>
</div>
<div class="mt-3" id="jest-score-fields" style="{{ old('has_jest_score') == '1' ? '' : 'display: none;' }}">
    <div class="row">
        <div class="col-md-4">
            <label for="jest_marks" class="form-label">JEST Marks</label>
            <input type="number" step="0.01" class="form-control @error('jest_marks') is-invalid @enderror" id="jest_marks" min="0" max="100" oninput="this.value = this.value.slice(0,3)" name="jest_marks" value="{{ old('jest_marks', $gateDetail->jest_marks ?? '') }}">
            @error('jest_marks') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label for="jest_year" class="form-label">JEST Score Valid Upto Year</label>
            <input type="number" class="form-control @error('jest_year') is-invalid @enderror" id="jest_year" name="jest_year" min="2020" max="2026" oninput="this.value = this.value.slice(0,4)" value="{{ old('jest_year', $gateDetail->jest_year ?? '') }}">
            @error('jest_year') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4"></div>
    </div>
</div>


    <h3 class="mt-5">Post Qualification Work Experience (If any)</h3>
    <small class="text-danger mb-4">Note* If there is no work experience to list, kindly remove the Experience row</small>
    <div class="mb-3">
        <button type="button" class="btn btn-primary mt-2" id="add-experience">Add More Experience</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Employer Name</th>
                    <th>Type of Organization</th>
                    <th>Post Held</th>
                    <th>Total Experience (in months)</th>
                    <th>Nature of Duties</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="experience-details-container">
                @php
                    $experienceData = $experienceDetail && $experienceDetail->isNotEmpty() ? $experienceDetail : collect([
                        ['employer_name' => '', 'organization_type' => '', 'post_held' => '', 'total_experience' => '', 'nature_of_duties' => '', 'from_date' => '', 'to_date' => ''],
                    ]);
                @endphp

                @foreach ($experienceData as $expIndex => $experience)
                    <tr class="experience-row" data-index="{{ $expIndex }}">
                        <td>
                            <input type="text" id="employer_name" class="form-control @error("experiences.$expIndex.employer_name") is-invalid @enderror" name="experiences[{{ $expIndex }}][employer_name]" value="{{ old("experiences.$expIndex.employer_name", $experience['employer_name'] ?? '') }}" required>
                            @error("experiences.$expIndex.employer_name") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <select class="form-select @error("experiences.$expIndex.organization_type") is-invalid @enderror" id="organization_type" name="experiences[{{ $expIndex }}][organization_type]" required>
                                <option value="">Select organization type</option>
                                <option value="Government" {{ old("experiences.$expIndex.organization_type", $experience['organization_type'] ?? '') == 'Government' ? 'selected' : '' }}>Government</option>
                                <option value="Private" {{ old("experiences.$expIndex.organization_type", $experience['organization_type'] ?? '') == 'Private' ? 'selected' : '' }}>Private</option>
                                <option value="Others" {{ old("experiences.$expIndex.organization_type", $experience['organization_type'] ?? '') == 'Others' ? 'selected' : '' }}>Others</option>
                            </select>
                            @error("experiences.$expIndex.organization_type") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="text" id="post_held" class="form-control @error("experiences.$expIndex.post_held") is-invalid @enderror" name="experiences[{{ $expIndex }}][post_held]" value="{{ old("experiences.$expIndex.post_held", $experience['post_held'] ?? '') }}" required>
                            @error("experiences.$expIndex.post_held") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="text" id="total_experience" class="form-control @error("experiences.$expIndex.total_experience") is-invalid @enderror" min="0" max="100" oninput="this.value = this.value.slice(0,2)" name="experiences[{{ $expIndex }}][total_experience]" value="{{ old("experiences.$expIndex.total_experience", $experience['total_experience'] ?? '') }}" required>
                            @error("experiences.$expIndex.total_experience") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="text" id="nature_of_duties" class="form-control @error("experiences.$expIndex.nature_of_duties") is-invalid @enderror" name="experiences[{{ $expIndex }}][nature_of_duties]" value="{{ old("experiences.$expIndex.nature_of_duties", $experience['nature_of_duties'] ?? '') }}" required>
                            @error("experiences.$expIndex.nature_of_duties") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm remove-experience">Remove</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>





        <div class="col-md-12 d-flex justify-content-between p-3">
            <a href="{{ route('student.form.show', 'personal') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Save & Next</button>
        </div>
    </form>
</div>
<script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let degreeIndex = document.querySelectorAll('#education-details-container .degree-row').length;
    let experienceIndex = document.querySelectorAll('#experience-details-container .experience-row').length;

    const gateScoreFields = document.getElementById('gate-score-fields');
    const gateYesRadio = document.getElementById('gate_yes');
    const gateNoRadio = document.getElementById('gate_no');
    const gateInputs = gateScoreFields.querySelectorAll('input, select');

    const ugcScoreFields = document.getElementById('ugc-score-fields');
    const ugcYesRadio = document.getElementById('ugc_yes');
    const ugcNoRadio = document.getElementById('ugc_no');
    const ugcInputs = ugcScoreFields.querySelectorAll('input');

    const jestScoreFields = document.getElementById('jest-score-fields');
    const jestYesRadio = document.getElementById('jest_yes');
    const jestNoRadio = document.getElementById('jest_no');
    const jestInputs = jestScoreFields.querySelectorAll('input');

    /*const expFields = document.getElementById('exp-fields');
    const expYesRadio = document.getElementById('exp_yes');
    const expNoRadio = document.getElementById('exp_no');
    const expInputs = expFields.querySelectorAll('input');*/
    

    // Toggle GATE fields
    function toggleGateFields() {
        const shouldShow = gateYesRadio.checked;
        gateScoreFields.style.display = shouldShow ? 'block' : 'none';
        gateInputs.forEach(input => {
            input.required = shouldShow;
            if (!shouldShow) {
                input.value = ''; // Empty the field when hiding
            }
        });
    }

    toggleGateFields();
    gateYesRadio.addEventListener('change', toggleGateFields);
    gateNoRadio.addEventListener('change', toggleGateFields);

    // UGC NET Score Toggle
    function toggleUgcFields() {
        const shouldShow = ugcYesRadio.checked;
        ugcScoreFields.style.display = shouldShow ? 'block' : 'none';

        const ugcinputs = ugcScoreFields.querySelectorAll('input, select'); // include selects too

    ugcinputs.forEach(input => {
        input.required = shouldShow;

        if (!shouldShow) {
            if (input.tagName === 'SELECT') {
                input.selectedIndex = 0; // Reset to "Select option"
            } else {
                input.value = ''; // Empty input fields
            }
        }
    });
        ugcInputs.forEach(input => {
            input.required = shouldShow;
            if (!shouldShow) {
                input.value = ''; // Empty the field when hiding
            }
        });
    }
    toggleUgcFields();
    ugcYesRadio.addEventListener('change', toggleUgcFields);
    ugcNoRadio.addEventListener('change', toggleUgcFields);

    // JEST Score Toggle
    function toggleJestFields() {
        const shouldShow = jestYesRadio.checked;
        jestScoreFields.style.display = shouldShow ? 'block' : 'none';
        jestInputs.forEach(input => {
            input.required = shouldShow;
            if (!shouldShow) {
                input.value = ''; // Empty the field when hiding
            }
        });
    }
    toggleJestFields();
    jestYesRadio.addEventListener('change', toggleJestFields);
    jestNoRadio.addEventListener('change', toggleJestFields);

   /* // Experience Toggle
    function toggleExpFields() {
    const shouldShow = expYesRadio.checked;
    expFields.style.display = shouldShow ? 'block' : 'none';

    const expinputs = expFields.querySelectorAll('input, select'); // include selects too

    expinputs.forEach(input => {
        input.required = shouldShow;

        if (!shouldShow) {
            if (input.tagName === 'SELECT') {
                input.selectedIndex = 0; // Reset to "Select "
            } else {
                input.value = ''; // Empty input fields
            }
        }
    });
}
    toggleExpFields();
    expYesRadio.addEventListener('change', toggleExpFields);
    expNoRadio.addEventListener('change', toggleExpFields);*/

    // Add Experience
    document.getElementById('add-experience').addEventListener('click', function () {
        const container = document.getElementById('experience-details-container');
        const newRow = document.createElement('tr');
        newRow.classList.add('experience-row');
        newRow.dataset.index = experienceIndex;

        newRow.innerHTML = `
            <td><input type="text" class="form-control" name="experiences[${experienceIndex}][employer_name]" required></td>
            <td>
                <select class="form-select" name="experiences[${experienceIndex}][organization_type]" required>
                    <option value="">Select organization type</option>
                    <option value="Government">Government</option>
                    <option value="Private">Private</option>
                    <option value="Others">Others</option>
                </select>
            </td>
            <td><input type="text" class="form-control" name="experiences[${experienceIndex}][post_held]" required></td>
            <td><input type="text" class="form-control" name="experiences[${experienceIndex}][total_experience]" required></td>
            <td><input type="text" class="form-control" name="experiences[${experienceIndex}][nature_of_duties]" required></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-experience">Remove</button></td>
        `;
        container.appendChild(newRow);
        experienceIndex++;
    });

    // Remove Experience
    document.getElementById('experience-details-container').addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('remove-experience')) {
            e.target.closest('tr').remove();
        }
    });


            // Degree options
        const degreeOptions = {
            'Category A': ['B.Sc', 'M.Sc', 'Int. M.Sc'],
            'Category B': ['M.E/M.Tech'],
            'Category D': ['B.E/B.Tech / B.Sc Engg / B.Sc [Tech].', 'M.Sc/Int.M.Sc.', 'M.E/M.Tech.'],
            'Category C': ['B.E/B.Tech', 'B.Sc Engg', 'B.Sc [Tech]']
        };
        let appliedFor = $('#applied_for_category').val().trim();  // <-- Trim value
                console.log("Applied For (trimmed):", `'${appliedFor}'`);

        $('.select-degree').each(function () {
            $(this).trigger('change');
            let $select = $(this);
            let selectedValue = $select.data('old-value') ?? '';

            $select.empty().append('<option value="">Select Degree</option>');

            if (degreeOptions[appliedFor]) {
                degreeOptions[appliedFor].forEach(function (degree) {
                    let selected = degree === selectedValue ? 'selected' : '';
                    $select.append(`<option value="${degree}" ${selected}>${degree}</option>`);
                });
            } else {
                console.warn("No degree options found for:", appliedFor);
            }
        });

        const disciplineOptions = {
            'B.Sc': ['Physics', 'Chemistry', 'Maths', 'Computer Science', 'Material Sciences', 'Life Science'],
            'M.Sc': ['Physics', 'Chemistry', 'Materials Science', 'Radiation Physics', 'Atmospheric Science / Meteorology', 'Life Science'],
            'Int. M.Sc': ['Physics', 'Chemistry', 'Materials Science', 'Radiation Physics', 'Atmospheric Science / Meteorology', 'Life Science'],
            'B.E/B.Tech': ['Chemical Engineering', 'Computer Science and Engineering', 'Electrical and Electronics Engineering', 'Metallurgical Engineering', 'Mechanical Engineering'],
            'B.E/B.Tech / B.Sc Engg / B.Sc [Tech].': ['Chemical Engineering', 'Computer Science and Engineering', 'Electrical and Electronics Engineering', 'Metallurgical Engineering', 'Mechanical Engineering'],
            'M.Sc/Int.M.Sc.': ['Physics', 'Chemistry'],
            'B.Sc Engg': ['Chemical Engineering', 'Computer Science and Engineering', 'Electrical and Electronics Engineering', 'Metallurgical Engineering', 'Mechanical Engineering'],
            'B.Sc [Tech]': ['Chemical Engineering', 'Computer Science and Engineering', 'Electrical and Electronics Engineering', 'Metallurgical Engineering', 'Mechanical Engineering'],
            'M.E/M.Tech': ['Nuclear Engineering', 'Nuclear Science & Technology', 'Atmospheric Science', 'Climate Science and Technology']
        };

    $('.select-degree').on('change', function () {
        const degree = $(this).val();
        const $row = $(this).closest('tr');
        const index = $row.data('index');
        const $disciplineCell = $row.find('td').eq(1);

        // Clear both select and input before appending new (but conditionally below)
        $disciplineCell.find('select, input').remove();

        // Decide whether to show input or select
        if (index == 1 || degree === 'B.Sc' || degree === 'M.E/M.Tech.') {
            // Create input
            const existingValue = $disciplineCell.data('selected') || '';
            $disciplineCell.append(`<input type="text" class="form-control" name="degrees[${index}][discipline]" value="${existingValue}" required />`);
        } else {
            // Create select
            const existingValue = $disciplineCell.data('selected') || '';
            const $select = $(`<select class="form-select discipline-select" name="degrees[${index}][discipline]" required><option value="">Select Discipline</option></select>`);
            
            if (disciplineOptions[degree]) {
                disciplineOptions[degree].forEach(function (discipline) {
                    const isSelected = discipline === existingValue ? 'selected' : '';
                    $select.append(`<option value="${discipline}" ${isSelected}>${discipline}</option>`);
                });
            }

            $disciplineCell.append($select);
            }
        });

    // Optional: trigger change if degree was pre-selected
    $('.select-degree').each(function () {
        $(this).trigger('change');
    });


    function toggleAncillaryBasedOnCategory() {
        const appliedCategory = $('#applied_for_category').val().trim();
        const shouldEnable = appliedCategory === 'Category A';

        $('.ancillary-select').prop('disabled', !shouldEnable);
    }

    // Call once on load
    toggleAncillaryBasedOnCategory();

    // Optional: also update if the category input changes (e.g., user edits it)
    $('#applied_for_category').on('input change', toggleAncillaryBasedOnCategory);



    /*Alert for duplicate degrees*/

    // Utility: Get all selected degrees
function getSelectedDegrees() {
    let selectedDegrees = [];
    $('.select-degree').each(function() {
        let val = $(this).val();
        if (val && val.trim() !== '') {
            selectedDegrees.push(val.trim());
        }
    });
    return selectedDegrees;
}

// Check if Int. M.Sc is selected anywhere
function isIntegratedMScSelected() {
    return getSelectedDegrees().includes('Int. M.Sc');
}
//degree for category C
function isDegreeSelectedForCategoryC() {
    const selectedDegrees = getSelectedDegrees();
    // Degrees relevant for Category C exclusivity
    const categoryCDegrees = ['B.E/B.Tech', 'B.Sc Engg', 'B.Sc [Tech]'];
    return selectedDegrees.some(degree => categoryCDegrees.includes(degree));
}

// On degree change, extend your logic for category A and C:
    $(document).on('change', '.select-degree', function() {
    const currentVal = $(this).val()?.trim() || '';
    const appliedFor = $('#applied_for_category').val().trim();
    

    if (!currentVal) return;

    if (appliedFor === 'Category A') {
        if (currentVal === 'Int. M.Sc') {
            const selectedDegrees = getSelectedDegrees();
            if (selectedDegrees.length > 1) {
                alert('Integrated M.Sc selected, you cannot have other separate B.Sc or M.Sc degrees.');
                $(this).val('');
                return;
            }
        } else {
            if (isIntegratedMScSelected()) {
                alert('You cannot add separate B.Sc or M.Sc degrees when Integrated M.Sc is selected.');
                $(this).val('');
                return;
            }
        }
    } 
    else if (appliedFor === 'Category C') {
        // If any of the three degrees already selected and trying to add another
        if (isDegreeSelectedForCategoryC()) {
            // If current selection is different and not empty
            if (getSelectedDegrees().filter(d => d === currentVal).length > 1 || getSelectedDegrees().length > 1) {
                alert('For Category C, only one degree can be selected among B.E/B.Tech, B.Sc Engg, or B.Sc [Tech].');
                $(this).val('');
                return;
            }
        }
    }

    //check for category D be/btech or msc
    const degrees = [];

    $('#education-details-container tr.degree-row').each(function () {
        const degree = $(this).find('select[name*="[degree]"]').val()?.trim().toLowerCase().replace(/\./g, '').replace(/\s+/g, '') || '';
        degrees.push(degree);
    });

    // For debugging
    console.log("Applied For:", appliedFor, "Degrees:", degrees);

    if (appliedFor === 'Category D') {

        const hasME_MTech = degrees.some(d => d.includes('me/mtech'));
        const hasBE_BTech_BScEngg = degrees.some(d =>
            d.includes('be/btech/bscengg/bsc[tech]') 
        );
        const hasMSc_IntMSc = degrees.some(d =>
            d.includes('msc/intmsc')
        );
        if (hasBE_BTech_BScEngg && hasMSc_IntMSc) {
        alert('For Category D, you must include only one group: either B.E/B.Tech/B.Sc Engg/B.Sc [Tech] OR M.Sc/Int. M.Sc — not both.');
        $(this).val('');
        return false;
    }

    }

    // Check for duplicates (general rule)
    const selectedDegrees = getSelectedDegrees();
    const count = selectedDegrees.filter(d => d === currentVal).length;
    if (count > 1) {
        alert(`Degree "${currentVal}" is already selected. Please choose another degree.`);
        $(this).val('');
        $(this).focus();
        return;
    }
});


// passing year check



    //add degree

 document.getElementById('add-degree').addEventListener('click', function () {

    const appliedFor = $('#applied_for_category').val().trim();

    if (appliedFor === 'Category A' && isIntegratedMScSelected()) {
        alert('Integrated M.Sc already selected. Cannot add another degree.');
        return; // Prevent adding new row
    }
    if (appliedFor === 'Category C' && isDegreeSelectedForCategoryC()) {
        alert('For Category C, only one degree can be selected among B.E/B.Tech, B.Sc Engg, or B.Sc [Tech]. Cannot add another degree.');
        return; // Prevent adding new row
    }

    const container = document.getElementById('education-details-container');
    const newRow = document.createElement('tr');
    newRow.classList.add('degree-row');
    newRow.dataset.index = degreeIndex;

    const degreeOptionsHtml = (degreeOptions[appliedFor] || [])
        .map(degree => `<option value="${degree}">${degree}</option>`)
        .join('');

    newRow.innerHTML = `
        <td>
            <select class="form-select select-degree" name="degrees[${degreeIndex}][degree]" data-index="${degreeIndex}" required>
                <option value="">Select Degree</option>
                ${degreeOptionsHtml}
            </select>
        </td>
        <td>
            <select class="form-select discipline-select" name="degrees[${degreeIndex}][discipline]" data-index="${degreeIndex}" required>
                <option value="">Select Discipline</option>
            </select>
        </td>
        <td>
            <select class="form-select ancillary-select" name="degrees[${degreeIndex}][ancillary_subject]" required>
                <option value="">Select ancillary</option>
                <option value="Chemistry" >Chemistry</option>
                                <option value="Physics" >Physics</option>
                                <option value="Physics, Mathematics and Chemistry">Physics, Mathematics and Chemistry</option>
                                <option value="Physics and Mathematics">Physics and Mathematics</option>
                                <option value="Chemistry and Mathematics">Chemistry and Mathematics</option>
                                <option value="Mathematical Physics">Mathematical Physics</option>
                                <option value="Numerical Methods">Numerical Methods</option>
                                <option value="Others">Others</option>
            </select>
        </td>
        <td><input type="text" class="form-control" id="institute" name="degrees[${degreeIndex}][institute]" required></td>
        <td><input type="text" class="form-control" id="board_university" name="degrees[${degreeIndex}][board_university]" required></td>
        <td><input type="month" class="form-control" name="degrees[${degreeIndex}][passing_month_year]" required></td>
        <td><input type="number" step="0.01" class="form-control" name="degrees[${degreeIndex}][aggregate]" required></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-degree">Remove</button></td>
    `;

    container.appendChild(newRow);

    const appliedForCurrent = $('#applied_for_category').val().trim();
        if (appliedForCurrent !== 'Category A') {
            $(newRow).find('.ancillary-select').prop('disabled', true);
        }
    degreeIndex++;

    // Re-bind change event for the newly added select-degree
    $(newRow).find('.select-degree').on('change', function () {
    const degree = $(this).val();
    const $row = $(this).closest('tr');
    const index = $row.data('index');

    // For B.Sc, show a textbox
    if (degree === 'B.Sc' || degree === 'M.E/M.Tech.') {
        $row.find('td:eq(1)').html(`
            <input type="text"
                   class="form-control"
                   id="discipline"
                   name="degrees[${index}][discipline]"
                   data-index="${index}"
                   required>
        `);
    } else {
        // Else show a select dropdown with options
        const $disciplineSelect = $(`
            <select class="form-select discipline-select"
                    name="degrees[${index}][discipline]"
                    data-index="${index}"
                    required>
                <option value="">Select Discipline</option>
            </select>
        `);

        if (disciplineOptions[degree]) {
            disciplineOptions[degree].forEach(function (discipline) {
                $disciplineSelect.append(`<option value="${discipline}">${discipline}</option>`);
            });
        }

        $row.find('td:eq(1)').html($disciplineSelect);
    }
});

/*//Bind blur event for the new passing_year input
const newInstituteInput = newRow.querySelector('input[type="text"][name^="degrees"][name$="[institute]"]');
    if(newInstituteInput) {
       bindValidateHandler(newInstituteInput);
    }*/

//Bind blur event for the new passing_year input
const newPassingInput = newRow.querySelector('input[type="month"][name^="degrees"][name$="[passing_month_year]"]');
    if(newPassingInput) {
       bindPassingMonthYearHandler(newPassingInput);
    }
    // Bind blur event for the new row's aggregate input
    const newAggregateInput = newRow.querySelector('input[name^="degrees"][name$="[aggregate]"]');
    if(newAggregateInput) {
       bindAggregateHandler(newAggregateInput);
    }

  

});    

 /* // Utility: Get all currently selected degree values (excluding empty ones)
  function getSelectedDegrees() {
    let selectedDegrees = [];
    $('.select-degree').each(function() {
        let val = $(this).val();
        if (val && val.trim() !== '') {
            selectedDegrees.push(val.trim());
        }
    });
    return selectedDegrees;
}

// On degree change, check for duplicates
$(document).on('change', '.select-degree', function() {
    const currentVal = $(this).val().trim();
    if (!currentVal) return; // skip if nothing selected

    // Count how many times this degree is selected
    const selectedDegrees = getSelectedDegrees();
    const count = selectedDegrees.filter(d => d === currentVal).length;

    if (count > 1) {
        alert(`Degree "${currentVal}" is already selected. Please choose another degree.`);
        $(this).val(''); // reset to empty
        // If you want, you can also focus back on this select
        $(this).focus();
    }
});*/


    // Remove Degree
    document.getElementById('education-details-container').addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('remove-degree')) {
            e.target.closest('tr').remove();
        }
    });

    const userCategory = document.getElementById('userCategory').value.trim().toLowerCase();
    const isReserved = ['sc', 'st', 'obc'].includes(userCategory);

    document.querySelectorAll('input[name^="degrees"][name$="[aggregate]"]').forEach(function (input) {
        input.addEventListener('blur', function () {
            const row = this.closest('tr');
            const index = parseInt(row.getAttribute('data-index'), 10);
            const value = parseFloat(this.value);

            if (isNaN(value)) return;

            // Set min percent: if index > 2 (i.e. from 3rd entry onward), check threshold
            const minAllowed = (index > 1) ? (isReserved ? 50 : 55) : 0;

            if (index > 1 && value < minAllowed) {
                alert(`Minimum required aggregate is ${minAllowed}% for your category.`);
                this.value = '';
                this.focus();
            } else if (value > 100) {
                alert('Aggregate cannot exceed 100%.');
                this.value = '';
                this.focus();
            }
        });
    });

   /* const gateSubjectOptions = {
    'Chemical Engineering': ['Chemical Engineering'],
    'Computer Science and Engineering': ['Computer Engineering'],
    'Electrical and Electronics Engineering': ['Electrical & Electronics'],
    'Metallurgical Engineering': ['Metallurgical Engineering'],
    'Mechanical Engineering': ['Mechanical Engineering'],
    'Chemistry': ['Chemistry'],
    'Physics': ['Physics'],
    // add more if needed
};

//gate subject on change on discipline
$(document).on('change', '.discipline-select', function () {
    const selectedDiscipline = $(this).val();
    const $gateSubjectSelect = $('#gate_subject');

    $gateSubjectSelect.empty().append('<option value="">Select Subject</option>');

    if (gateSubjectOptions[selectedDiscipline]) {
        gateSubjectOptions[selectedDiscipline].forEach(function (subject) {
            $gateSubjectSelect.append(`<option value="${subject}">${subject}</option>`);
        });
    }
});*/

const passingMonthYearInputs = document.querySelectorAll('input[type="month"][name^="degrees"][name$="[passing_month_year]"]');

    passingMonthYearInputs.forEach(input => {
        input.addEventListener('blur', function () {
            const selectedValue = this.value; // Format: YYYY-MM
            if (selectedValue) {
                const year = parseInt(selectedValue.substring(0, 4));
                const currentYear = new Date().getFullYear();
                const minYear = 1975;

                if (year < minYear || year > currentYear) {
                    alert(`Please select a valid year of passing.`);
                    this.value = ''; // Clear the invalid input
                }
            }
        });
    });

    /*function bindValidateHandler(input) {
    input.addEventListener('blur', function () {
        const selectedValue = this.value;
        if (selectedValue) {
            // only letters and space for board_university and gate_subject
                $(document).ready(function () {
                // Allow only letters and spaces for names
                $('#institute').on('input', function () {
                    selectedValue = selectedValue.replace(/[^a-zA-Z\s]/g, '');
                });
            });
            
        }
    });
}*/

    function bindPassingMonthYearHandler(input) {
    input.addEventListener('blur', function () {
        const selectedValue = this.value; // Format: YYYY-MM
        if (selectedValue) {
            const year = parseInt(selectedValue.substring(0, 4));
            const currentYear = new Date().getFullYear();
            const minYear = 1975;
            if (year < minYear || year > currentYear) {
                alert("Please select a valid year of passing.");
                this.value = ''; // Clear the invalid input
                this.focus();     // Re-focus the input
            }
        }
    });
}

function bindAggregateHandler(input) {
    input.addEventListener('blur', function () {
        const row = this.closest('tr');
        const index = parseInt(row.getAttribute('data-index'), 10);
        const value = parseFloat(this.value);
        if (isNaN(value)) return;

        const userCategory = document.getElementById('userCategory').value.trim().toLowerCase();
        const isReserved = ['sc', 'st', 'obc'].includes(userCategory);
        // For rows with index > 1, set min: 50 for reserved, 55 for others. For index 0/1, no min.
        const minAllowed = (index > 1) ? (isReserved ? 50 : 55) : 0;

        if (index > 1 && value < minAllowed) {
            alert(`Minimum required aggregate is ${minAllowed}% for your category.`);
            this.value = '';
            this.focus();
        } else if (value > 100) {
            alert("Aggregate cannot exceed 100%.");
            this.value = '';
            this.focus();
        }
    });
}
// aggregate check if non-numeric and character like e
$(document).on('input', 'input[name^="degrees"][name$="[aggregate]"]', function (e) {
        const value = $(this).val();

        // Check if the value contains non-numeric characters (excluding dot and digits)
        if (/[^0-9.]/.test(value)) {
            alert("Only numbers are allowed in Aggregate (%) field.");
            // Remove non-numeric characters
            $(this).val(value.replace(/[^0-9.]/g, ''));
        }
    });

    // Optional: prevent typing 'e', 'E', '+', '-' directly (for scientific notation)
    $(document).on('keydown', 'input[name^="degrees"][name$="[aggregate]"]', function (e) {
        if (['e', 'E', '+', '-'].includes(e.key)) {
            e.preventDefault();
            //alert("Letters and special symbols like 'e', '+', '-' are not allowed in Aggregate (%)");
            alert("Enter a valid Aggregate (%)");
        }
    });

// For dynamically added inputs, allow only letters and spaces for education:
$(document).on('input', 'input[name*="[board_university]"], input[name*="[institute]"], input[name*="[discipline]"]', function () {
    this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
});

// For dynamically added inputs, allow only letters and spaces for experience:
$(document).on('input', 'input[name*="[employer_name]"], input[name*="[organization_type]"], input[name*="[post_held]"], input[name*="[nature_of_duties]"]', function () {
    this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
});

// For dynamically added inputs, allow only letters and spaces for gate_subject:
$(document).on('input', 'input[name="gate_subject"]', function () {
    this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
});

// For dynamically added inputs, allow only numbers:
$(document).on('input', 'input[name*="[total_experience]"]', function () {
    this.value = this.value.replace(/[^0-9]/g, '');
});

/*//Validation for gateugcjest years
$(document).ready(function () {
    const selector = 'input[name="gate_year"], input[name="ugc_year"], input[name="jest_year"]';

    // Block dot (.) and other non-numeric characters
    $(document).on('keydown', selector, function (e) {
        const key = e.key;
        if (key === '.' || (!/[0-9]/.test(key) && key !== 'Backspace' && key !== 'Tab' && key !== 'ArrowLeft' && key !== 'ArrowRight')) {
            e.preventDefault();
        }
    });

    // Validate on blur
    $(document).on('blur', selector, function () {
        const value = $(this).val().trim();
        const year = Number(value);
        const $input = $(this);

        // Remove previous error
        $input.removeClass('is-invalid');
        $input.next('.text-danger').remove();

        // Check for 4-digit year between 2020 and 2030
        if (!/^\d{4}$/.test(value) || year < 2020 || year > 2028) {
            $input.addClass('is-invalid');
            $input.after('<div class="text-danger small">Enter a valid 4-digit year between 2020 and 2030.</div>');
        }
    });
});*/


    /*// only letters and space for board_university and gate_subject
    $(document).ready(function () {
    
    // Allow only letters and spaces for names
    $('#gate_subject , #board_university, #institute, #discipline').on('input', function () {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
    });
 
    //only numbers
    $('#total_experience').on('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '');
});

});*/

//Validate fellowship or lectureship
const ugcFellowshipSelect = document.getElementById('ugc_fellowship');

    ugcFellowshipSelect.addEventListener('change', function() {
        if (this.value === 'Lectureship') {
            alert('SLET/Lectureship is not eligible.');
            // Optionally, you can reset the select box
            this.selectedIndex = 0; // Select the "Select Option"
        }
    });


$('#education_form').on('submit', function (e) {
    
    const degrees = [];

    $('#education-details-container tr.degree-row').each(function () {
        /*const degree = $(this).find('select[name*="[degree]"]').val()?.trim().toLowerCase() || '';
        const disciplineRaw = $(this).find('select[name*="[discipline]"], input[name*="[discipline]"]').val() || '';
        const discipline = disciplineRaw.trim().toLowerCase();
        const disciplineNorm = disciplineRaw.toLowerCase().replace(/[^a-z]/g, '');
        const ancillaryRaw = $(this).find('select[name*="[ancillary_subject]"]').val();
        const ancillary = ancillaryRaw?.toLowerCase().replace(/and|,/gi, ',').split(',').map(s => s.trim()) || [];

        degrees.push({ degree, discipline, disciplineNorm, ancillary });*/

        const degree = $(this).find('select[name*="[degree]"]').val()?.trim().toLowerCase() || '';
        const disciplineRaw = $(this).find('select[name*="[discipline]"], input[name*="[discipline]"]').val() || '';
        const discipline = disciplineRaw.trim().toLowerCase();
        const disciplineNorm = disciplineRaw.toLowerCase().replace(/[^a-z]/g, '');
        const ancillaryRaw = $(this).find('select[name*="[ancillary_subject]"]').val() || '';
        const ancillary = ancillaryRaw.trim().toLowerCase();

        degrees.push({ degree, discipline, disciplineNorm, ancillary });

    });

     // To check is new row added for category A and categroy D

    const applied_for = $('#applied_for_category').val()?.trim();
    function normalize(str) {
    return str.toLowerCase().replace(/\s+/g, '').replace(/\./g, '');
}

    for(let g of degrees){
// Collection of category A degrees
const hasBSc = degrees.some(g => normalize(g.degree) === 'bsc');
const hasMSc = degrees.some(g => normalize(g.degree) === 'msc');
const hasIntMSc = degrees.some(g => normalize(g.degree) === 'intmsc');

// Category A check
if (applied_for === 'Category A') {
    if (hasBSc && !hasMSc && !hasIntMSc) {
        alert('You have selected only B.Sc. Please add a row for M.Sc for Category A.');
        e.preventDefault(); return false;
    }

    if (!(hasIntMSc || (hasBSc && hasMSc))) {
        alert('For Category A, either Int. M.Sc or both B.Sc and M.Sc must be included.');
        e.preventDefault(); return false;
    }
}

// Collection of category D degrees
const hasBeBtech = degrees.some(g => normalize(g.degree) === 'be/btech/bscengg/bsc[tech]');
const hasMscIntMsc = degrees.some(g => normalize(g.degree) === 'msc/intmsc.');
const hasMtech = degrees.some(g => normalize(g.degree) === 'me/mtech');

// Category D check
if (applied_for === 'Category D') {
    if (hasBeBtech && !hasMtech) {
        alert('You have selected only B.E/B.Tech Please add a row for M.E/M.Tech.');
        e.preventDefault(); return false;
    }
        if (hasMscIntMsc && !hasMtech) {
        alert('You have selected only M.Sc/Int.M.Sc Please add a row for M.E/M.Tech.');
        e.preventDefault(); return false;
    }

    if (!((hasBeBtech && hasMtech ) || (hasMscIntMsc && hasMtech))) {
        alert('Add another row, For Category D, either B.E/B.Tech and M.E/M.Tech or  M.Sc/Int.M.Sc and M.E/M.Tech must be included.');
        e.preventDefault(); return false;
    }
}



    }



    // validation for category A bsc and msc
    for (let d of degrees) {
        if (d.degree !== 'm.sc') continue;
        const bscAncillaries = degrees.filter(deg => deg.degree === 'b.sc').map(deg => deg.ancillary);
        const bscDisciplines = degrees.filter(deg => deg.degree === 'b.sc').map(deg => deg.disciplineNorm);

        if (d.discipline === 'physics') {
            if (bscAncillaries.includes('chemistry') &&
                (d.ancillary.includes('mathematical physics') || d.ancillary.includes('numerical methods'))) {
                continue;
            } else {
                alert('For M.Sc Physics, B.Sc ancillary must be Chemistry and M.Sc ancillary must include Mathematical Physics or Numerical Methods.');
                e.preventDefault(); return false;
            }
        }

        if (d.discipline === 'materials science') {
            const bscHasAll = bscAncillaries.includes('physics, mathematics and chemistry');
            const disciplineValid = bscDisciplines.includes('materialsscience') || bscDisciplines.includes('materialciences') || bscDisciplines.includes('materialssciences') || bscDisciplines.includes('materials science') || bscDisciplines.includes('material sciences') || bscDisciplines.includes('materials sciences') || bscDisciplines.includes('material science') || bscDisciplines.includes('materialscience');
            if (bscHasAll || disciplineValid) {
                continue;
            } else {
                alert('For M.Sc Materials Science, B.Sc ancillary must be Physics, Chemistry, and Mathematics, or the discipline must be Materials Science.');
                e.preventDefault(); return false;
            }
        }

        if (d.discipline === 'chemistry') {
            //const bscHasCombo = bscAncillaries.includes('physics and mathematics') || bscAncillaries.includes('chemistry and mathematics');
            if (bscAncillaries.includes('physics and mathematics')) {
                continue;
            } else {
                alert('For M.Sc Chemistry, B.Sc ancillary must be Physics and Mathematics.');
                e.preventDefault(); return false;
            }
        }

        if (d.discipline === 'radiation physics') {
            const bscHasCombo = bscAncillaries.includes('physics and mathematics') || bscAncillaries.includes('chemistry and mathematics');
            const mscHas = d.ancillary.includes('mathematical physics');
            if (bscHasCombo && mscHas) {
                continue;
            } else {
                alert('For M.Sc Radiation Physics, B.Sc ancillary must be Physics and Mathematics or Chemistry and Mathematics, and M.Sc ancillary subject must be Mathematical Physics.');
                e.preventDefault(); return false;
            }
        }

        if (d.discipline === 'atmospheric science / meteorology') {
            if (bscAncillaries.includes('physics and mathematics')) {
                continue;
            } else {
                alert('For M.Sc Atmospheric Science / Meteorology, B.Sc ancillary must be Physics and Mathematics.');
                e.preventDefault(); return false;
            }
        }

        if (d.discipline === 'life science') {
            //const bscHasCombo = bscAncillaries.includes('physics and mathematics') || bscAncillaries.includes('chemistry and mathematics');
            if (bscAncillaries.includes('physics') || bscAncillaries.includes('chemistry')) {
                continue;
            } else {
                alert('For M.Sc Life Science, B.Sc ancillary must be Physics or Chemistry.');
                e.preventDefault(); return false;
            }
        }
    }

    

    return true; // allow form submission
});





});
</script>








