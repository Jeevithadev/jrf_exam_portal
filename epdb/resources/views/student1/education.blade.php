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
    <form action="{{ route('student.form.save', ['step' => $step]) }}" method="POST">
    @csrf

    <div class="mb-3">
        <button type="button" id="add-degree" class="btn btn-outline-primary">Add Another Degree</button>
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
                        ['degree' => 'SSLC', 'discipline' => '', 'institute' => '', 'board_university' => '', 'ancillary_subject' => '', 'enrolment_month_year' => '', 'passing_month_year' => '', 'aggregate' => ''],
                        ['degree' => 'HSC', 'discipline' => '', 'institute' => '', 'board_university' => '', 'ancillary_subject' => '', 'enrolment_month_year' => '', 'passing_month_year' => '', 'aggregate' => ''],
                        ['degree' => '', 'discipline' => '', 'institute' => '', 'board_university' => '', 'ancillary_subject' => '', 'enrolment_month_year' => '', 'passing_month_year' => '', 'aggregate' => ''],
                    ]);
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
                        <td>
                            @if ($index < 2)
                                <input type="text" class="form-control" name="degrees[{{ $index }}][discipline]" value="{{ old("degrees.$index.discipline", $degree['discipline'] ?? '') }}" disabled>
                            @else
                                <select class="form-select discipline-select" name="degrees[{{ $index }}][discipline]" data-index="{{ $index }}" data-selected="{{ old("degrees.$index.discipline", $degree['discipline'] ?? '') }}" required>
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
                            <select class="form-select mode-of-study-select @error("degrees.$index.ancillary_subject") is-invalid @enderror" name="degrees[{{ $index }}][ancillary_subject]" required>
                                <option value="">Select ancillary</option>
                                <option value="PCM" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'PCM' ? 'selected' : '' }}>PCM</option>
                                <option value="Physics" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'Physics' ? 'selected' : '' }}>Physics</option>
                                <option value="Mathematics" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'Mathematics' ? 'selected' : '' }}>Mathematics</option>
                                <option value="Chemistry and Mathematics" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'Chemistry and Mathematics' ? 'selected' : '' }}>Chemistry and Mathematics</option>
                                <option value="Mathematical Physics" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'Mathematical Physics' ? 'selected' : '' }}>Mathematical Physics</option>
                                <option value="Physics/ Chemistry" {{ old("degrees.$index.ancillary_subject", $degree['ancillary_subject'] ?? '') == 'Physics/ Chemistry' ? 'selected' : '' }}>Physics/ Chemistry</option>
                            </select>
                            @endif
                            @error("degrees.$index.ancillary_subject") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="text" class="form-control @error("degrees.$index.institute") is-invalid @enderror" name="degrees[{{ $index }}][institute]" value="{{ old("degrees.$index.institute", $degree['institute'] ?? '') }}" required>
                            @error("degrees.$index.institute") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="text" class="form-control @error("degrees.$index.board_university") is-invalid @enderror" name="degrees[{{ $index }}][board_university]" value="{{ old("degrees.$index.board_university", $degree['board_university'] ?? '') }}" required>
                            @error("degrees.$index.board_university") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        
                        
                        <td>
                            <input type="month" class="form-control @error("degrees.$index.passing_month_year") is-invalid @enderror" name="degrees[{{ $index }}][passing_month_year]" value="{{ old("degrees.$index.passing_month_year", $degree['passing_month_year'] ?? '') }}" required>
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
            <label for="gate_marks" class="form-label">GATE Marks</label>
            <input type="number" step="0.01" class="form-control @error('gate_marks') is-invalid @enderror" id="gate_marks" name="gate_marks" value="{{ old('gate_marks', $gateDetail->gate_marks ?? '') }}" required>
            @error('gate_marks') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label for="gate_year" class="form-label">GATE Score Valid Upto Year</label>
            <input type="number"
                class="form-control @error('gate_year') is-invalid @enderror"
                name="gate_year"
                min="2020" max="2030"
                oninput="this.value = this.value.slice(0,4)"  {{-- limit to 4 digits --}}
                value="{{ old('gate_year', $gateDetail->gate_year ?? '') }}" required>
            @error('gate_year') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
    <label for="gate_subject" class="form-label">GATE Subject</label>
    <select class="form-select @error('gate_subject') is-invalid @enderror" id="gate_subject" name="gate_subject" required>
        <option value="">Select Subject</option>
        <option value="Chemical Engineering" {{ old('gate_subject', $gateDetail->gate_subject ?? '') == 'Chemical Engineering' ? 'selected' : '' }}>Chemical Engineering</option>
        <option value="Computer Engineering" {{ old('gate_subject', $gateDetail->gate_subject ?? '') == 'Computer Engineering' ? 'selected' : '' }}>Computer Engineering</option>
        <option value="Electrical & Electronics" {{ old('gate_subject', $gateDetail->gate_subject ?? '') == 'Electrical & Electronics' ? 'selected' : '' }}>Electrical & Electronics</option>
        <option value="Metallurgical Engineering" {{ old('gate_subject', $gateDetail->gate_subject ?? '') == 'Metallurgical Engineering' ? 'selected' : '' }}>Metallurgical Engineering</option>
        <option value="Mechanical Engineering" {{ old('gate_subject', $gateDetail->gate_subject ?? '') == 'Mechanical Engineering' ? 'selected' : '' }}>Mechanical Engineering</option>
        <option value="Chemistry" {{ old('gate_subject', $gateDetail->gate_subject ?? '') == 'Chemistry' ? 'selected' : '' }}>Chemistry</option>
        <option value="Physics" {{ old('gate_subject', $gateDetail->gate_subject ?? '') == 'Physics' ? 'selected' : '' }}>Physics</option>
    </select>
    @error('gate_subject') <div class="text-danger small">{{ $message }}</div> @enderror
</div>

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
        <div class="col-md-6">
            <label for="ugc_marks" class="form-label">UGC NET Marks</label>
            <input type="number" step="0.01" class="form-control @error('ugc_marks') is-invalid @enderror" id="ugc_marks" name="ugc_marks" value="{{ old('ugc_marks', $ugcDetail->ugc_marks ?? '') }}">
            @error('ugc_marks') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="ugc_year" class="form-label">UGC NET Score Valid Upto Year</label>
            <input type="number" class="form-control @error('ugc_year') is-invalid @enderror" id="ugc_year" name="ugc_year" min="2020" max="2030" oninput="this.value = this.value.slice(0,4)" value="{{ old('ugc_year', $ugcDetail->ugc_year ?? '') }}">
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
        <div class="col-md-6">
            <label for="jest_marks" class="form-label">JEST Marks</label>
            <input type="number" step="0.01" class="form-control @error('jest_marks') is-invalid @enderror" id="jest_marks" name="jest_marks" value="{{ old('jest_marks', $jestDetail->jest_marks ?? '') }}">
            @error('jest_marks') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="jest_year" class="form-label">JEST Score Valid Upto Year</label>
            <input type="number" class="form-control @error('jest_year') is-invalid @enderror" id="jest_year" name="jest_year" min="2020" max="2030" oninput="this.value = this.value.slice(0,4)" value="{{ old('jest_year', $jestDetail->jest_year ?? '') }}">
            @error('jest_year') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
    </div>
</div>


    <h3 class="mt-5 mb-4">Post Qualification Work Experience (If any)</h3>

    <div class="mb-3">
        <button type="button" class="btn btn-outline-primary mt-2" id="add-experience">Add More Experience</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Employer Name</th>
                    <th>Type of Organization</th>
                    <th>Post Held</th>
                    <th>Total Experience (in years/months)</th>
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
                            <input type="text" class="form-control @error("experiences.$expIndex.employer_name") is-invalid @enderror" name="experiences[{{ $expIndex }}][employer_name]" value="{{ old("experiences.$expIndex.employer_name", $experience['employer_name'] ?? '') }}" required>
                            @error("experiences.$expIndex.employer_name") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <select class="form-select @error("experiences.$expIndex.organization_type") is-invalid @enderror" name="experiences[{{ $expIndex }}][organization_type]" required>
                                <option value="">Select organization type</option>
                                <option value="Government" {{ old("experiences.$expIndex.organization_type", $experience['organization_type'] ?? '') == 'Government' ? 'selected' : '' }}>Government</option>
                                <option value="Private" {{ old("experiences.$expIndex.organization_type", $experience['organization_type'] ?? '') == 'Private' ? 'selected' : '' }}>Private</option>
                                <option value="Others" {{ old("experiences.$expIndex.organization_type", $experience['organization_type'] ?? '') == 'Others' ? 'selected' : '' }}>Others</option>
                            </select>
                            @error("experiences.$expIndex.organization_type") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="text" class="form-control @error("experiences.$expIndex.post_held") is-invalid @enderror" name="experiences[{{ $expIndex }}][post_held]" value="{{ old("experiences.$expIndex.post_held", $experience['post_held'] ?? '') }}" required>
                            @error("experiences.$expIndex.post_held") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="text" class="form-control @error("experiences.$expIndex.total_experience") is-invalid @enderror" name="experiences[{{ $expIndex }}][total_experience]" value="{{ old("experiences.$expIndex.total_experience", $experience['total_experience'] ?? '') }}" required>
                            @error("experiences.$expIndex.total_experience") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="text" class="form-control @error("experiences.$expIndex.nature_of_duties") is-invalid @enderror" name="experiences[{{ $expIndex }}][nature_of_duties]" value="{{ old("experiences.$expIndex.nature_of_duties", $experience['nature_of_duties'] ?? '') }}" required>
                            @error("experiences.$expIndex.nature_of_duties") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <!--<td>
                            <input type="date" class="form-control @error("experiences.$expIndex.from_date") is-invalid @enderror" name="experiences[{{ $expIndex }}][from_date]" value="{{ old("experiences.$expIndex.from_date", $experience['from_date'] ?? '') }}" required>
                            @error("experiences.$expIndex.from_date") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>
                        <td>
                            <input type="date" class="form-control @error("experiences.$expIndex.to_date") is-invalid @enderror" name="experiences[{{ $expIndex }}][to_date]" value="{{ old("experiences.$expIndex.to_date", $experience['to_date'] ?? '') }}" required>
                            @error("experiences.$expIndex.to_date") <div class="text-danger small">{{ $message }}</div> @enderror
                        </td>-->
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

    // Toggle GATE fields
    function toggleGateFields() {
        gateScoreFields.style.display = gateYesRadio.checked ? 'block' : 'none';
    }

    toggleGateFields();
    gateYesRadio.addEventListener('change', toggleGateFields);
    gateNoRadio.addEventListener('change', toggleGateFields);

    // UGC NET Score Toggle
const ugcScoreFields = document.getElementById('ugc-score-fields');
const ugcYesRadio = document.getElementById('ugc_yes');
const ugcNoRadio = document.getElementById('ugc_no');

function toggleUgcFields() {
    ugcScoreFields.style.display = ugcYesRadio.checked ? 'block' : 'none';
}
toggleUgcFields();
ugcYesRadio.addEventListener('change', toggleUgcFields);
ugcNoRadio.addEventListener('change', toggleUgcFields);

// JEST Score Toggle
const jestScoreFields = document.getElementById('jest-score-fields');
const jestYesRadio = document.getElementById('jest_yes');
const jestNoRadio = document.getElementById('jest_no');

function toggleJestFields() {
    jestScoreFields.style.display = jestYesRadio.checked ? 'block' : 'none';
}
toggleJestFields();
jestYesRadio.addEventListener('change', toggleJestFields);
jestNoRadio.addEventListener('change', toggleJestFields);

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
    'Category A': ['B.Sc', 'M.Sc'],
    'Category B': ['B.E/B.Tech', 'M.E/M.Tech'],
    'Category D': ['B.E/B.Tech', 'M.E/M.Tech'],
    'Category C': ['B.E/B.Tech', 'B.Sc Engg', 'B.Sc [Tech]']
};
let appliedFor = $('#applied_for_category').val().trim();  // <-- Trim value
        console.log("Applied For (trimmed):", `'${appliedFor}'`);

        $('.select-degree').each(function () {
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
        'B.Sc': ['Physics', 'Chemistry', 'Maths', 'Computer Science', 'Material Sciences'],
        'M.Sc': ['Physics', 'Chemistry', 'Material Science', 'Radiation Physics', 'Atmospheric Science / Meteorology', 'Life Science'],
        'B.E/B.Tech' : ['Chemical Engineering', 'Computer Science and Engineering', 'Electrical and Electronics Engineering', 'Metallurgical Engineering', 'Mechanical Engineering'],
        'B.Sc Engg' : ['Chemical Engineering', 'Computer Science and Engineering', 'Electrical and Electronics Engineering', 'Metallurgical Engineering', 'Mechanical Engineering'],
        'B.Sc [Tech]' : ['Chemical Engineering', 'Computer Science and Engineering', 'Electrical and Electronics Engineering', 'Metallurgical Engineering', 'Mechanical Engineering'],
        'M.E/M.Tech' : ['Nuclear Engineering / Nuclear Science & Technology', 'Atmospheric Science/Climate Science and Technology']
    };

    $('.select-degree').on('change', function () {
        const degree = $(this).val();
        const index = $(this).closest('tr').data('index');
        const $disciplineSelect = $(`select[name="degrees[${index}][discipline]"]`);
        const selectedDiscipline = $disciplineSelect.data('selected'); // Get from data-selected

        $disciplineSelect.empty().append('<option value="">Select Discipline</option>');

        if (disciplineOptions[degree]) {
            disciplineOptions[degree].forEach(function (discipline) {
                const isSelected = discipline === selectedDiscipline ? 'selected' : '';
            $disciplineSelect.append(`<option value="${discipline}" ${isSelected}>${discipline}</option>`);
            });
        }
    });

    // Optional: trigger change if degree was pre-selected
    $('.select-degree').each(function () {
        $(this).trigger('change');
    });

    function toggleAncillaryBasedOnCategory() {
        const appliedCategory = $('#applied_for_category').val().trim();
        const shouldEnable = appliedCategory === 'Category A';

        $('.mode-of-study-select').prop('disabled', !shouldEnable);
    }

    // Call once on load
    toggleAncillaryBasedOnCategory();

    // Optional: also update if the category input changes (e.g., user edits it)
    $('#applied_for_category').on('input change', toggleAncillaryBasedOnCategory);

    //add degree

document.getElementById('add-degree').addEventListener('click', function () {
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
            <select class="form-select mode-of-study-select" name="degrees[${degreeIndex}][ancillary_subject]" required>
                <option value="">Select ancillary</option>
                <option value="PCM">PCM</option>
                <option value="Physics">Physics</option>
                <option value="Mathematics">Mathematics</option>
                <option value="Chemistry and Mathematics">Chemistry and Mathematics</option>
                <option value="Mathematical Physics">Mathematical Physics</option>
                <option value="Physics/ Chemistry">Physics/ Chemistry</option>
            </select>
        </td>
        <td><input type="text" class="form-control" name="degrees[${degreeIndex}][institute]" required></td>
        <td><input type="text" class="form-control" name="degrees[${degreeIndex}][board_university]" required></td>
        <td><input type="month" class="form-control" name="degrees[${degreeIndex}][passing_month_year]" required></td>
        <td><input type="number" step="0.01" class="form-control" name="degrees[${degreeIndex}][aggregate]" required></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-degree">Remove</button></td>
    `;

    container.appendChild(newRow);

    const appliedForCurrent = $('#applied_for_category').val().trim();
if (appliedForCurrent !== 'Category A') {
    $(newRow).find('.mode-of-study-select').prop('disabled', true);
}
    degreeIndex++;

    // Re-bind change event for the newly added select-degree
$(newRow).find('.select-degree').on('change', function () {
    const degree = $(this).val();
    const index = $(this).closest('tr').data('index');
    const $disciplineSelect = $(`select[name="degrees[${index}][discipline]"]`);

    $disciplineSelect.empty().append('<option value="">Select Discipline</option>');

    if (disciplineOptions[degree]) {
        disciplineOptions[degree].forEach(function (discipline) {
            $disciplineSelect.append(`<option value="${discipline}">${discipline}</option>`);
        });
    }
});

});    

    // Remove Degree
    document.getElementById('education-details-container').addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('remove-degree')) {
            e.target.closest('tr').remove();
        }
    });

    /*const userCategory = document.getElementById('userCategory').value;
    const minAggregate = (userCategory === 'SC' || userCategory === 'ST' || userCategory === 'OBC') ? 50 : 55;

    document.querySelectorAll('.aggregate-input').forEach(function (input) {
        input.setAttribute('min', minAggregate);
    });*/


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

    const gateSubjectOptions = {
    'Chemical Engineering': ['Chemical Engineering'],
    'Computer Science and Engineering': ['Computer Engineering'],
    'Electrical and Electronics Engineering': ['Electrical & Electronics'],
    'Metallurgical Engineering': ['Metallurgical Engineering'],
    'Mechanical Engineering': ['Mechanical Engineering'],
    'Chemistry': ['Chemistry'],
    'Physics': ['Physics'],
    // add more if needed
};
$(document).on('change', '.discipline-select', function () {
    const selectedDiscipline = $(this).val();
    const $gateSubjectSelect = $('#gate_subject');

    $gateSubjectSelect.empty().append('<option value="">Select Subject</option>');

    if (gateSubjectOptions[selectedDiscipline]) {
        gateSubjectOptions[selectedDiscipline].forEach(function (subject) {
            $gateSubjectSelect.append(`<option value="${subject}">${subject}</option>`);
        });
    }
});


});
</script>






