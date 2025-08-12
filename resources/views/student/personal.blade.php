<div class="container bg-light rounded">
    <h3 class="mb-4">Personal Information</h3>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('student.form.save', ['step' => $step]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">

            <div class="col-md-6 mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" readonly class="form-control" value="{{ $user->name ?? '' }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="applied_for_category" class="form-label">Post Applied For Category</label>
                <select class="form-select" name="applied_for_category" id="applied_for_category" required>
                    <option value="">Select Category</option>
                    <option value="Category A" {{ old('applied_for_category', $personalDetail->applied_for_category ?? '') == 'Category A' ? 'selected' : '' }}>Category A</option>
                    <option value="Category B" {{ old('applied_for_category', $personalDetail->applied_for_category ?? '') == 'Category B' ? 'selected' : '' }}>Category B</option>
                    <option value="Category C" {{ old('applied_for_category', $personalDetail->applied_for_category ?? '') == 'Category C' ? 'selected' : '' }}>Category C</option>
                    <option value="Category D" {{ old('applied_for_category', $personalDetail->applied_for_category ?? '') == 'Category D' ? 'selected' : '' }}>Category D</option>
                </select>
                @error('applied_for_category')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="qualification" class="form-label">Qualification</label>
                <select class="form-select" name="qualification" id="qualification" required>
                    <option value="">Select option</option>
                </select>
                @error('qualification')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="fellowship" class="form-label">Fellowship</label>
                <select class="form-select" name="fellowship" id="fellowship" required>
                    <option value="">Select option</option>
                </select>
                @error('fellowship')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="father_name" class="form-label">Father's Name</label>
                <input type="text" class="form-control" name="father_name" id="father_name" value="{{ old('father_name', $personalDetail->father_name ?? '') }}" required>
                @error('father_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="mother_name" class="form-label">Mother's Name</label>
                <input type="text" class="form-control" name="mother_name" id="mother_name" value="{{ old('mother_name', $personalDetail->mother_name ?? '') }}" required>
                @error('mother_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

           <div class="col-md-6 mb-3">
                <label for="dob" class="form-label">Date of Birth</label>
                <input type="text" class="form-control" name="dob" id="dob" value="{{ old('dob', $user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth)->format('d/m/Y') : '') }}">
                @error('dob') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Gender</label>
                <input type="text" class="form-control" name="gender" id="gender" value="{{ $user->gender ?? '' }}" readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label for="marital_status" class="form-label">Marital Status</label>
                <select class="form-select" name="marital_status" id="marital_status" required>
                    <option value="">Select Marital Status</option>
                    <option value="Single" {{ old('marital_status', $personalDetail->marital_status ?? '') == 'Single' ? 'selected' : '' }}>Single</option>
                    <option value="Married" {{ old('marital_status', $personalDetail->marital_status ?? '') == 'Married' ? 'selected' : '' }}>Married</option>
                    <option value="Divorced" {{ old('marital_status', $personalDetail->marital_status ?? '') == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                    <option value="Widowed" {{ old('marital_status', $personalDetail->marital_status ?? '') == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                </select>
                @error('marital_status')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="religion" class="form-label">Religion</label>
                <select class="form-select" name="religion" id="religion" required>
                    <option value="">Select Religion</option>
                    <option value="Hindu" {{ old('religion', $personalDetail->religion ?? '') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                    <option value="Muslim" {{ old('religion', $personalDetail->religion ?? '') == 'Muslim' ? 'selected' : '' }}>Muslim</option>
                    <option value="Christian" {{ old('religion', $personalDetail->religion ?? '') == 'Christian' ? 'selected' : '' }}>Christian</option>
                    <option value="Sikh" {{ old('religion', $personalDetail->religion ?? '') == 'Sikh' ? 'selected' : '' }}>Sikh</option>
                    <option value="Jain" {{ old('religion', $personalDetail->religion ?? '') == 'Jain' ? 'selected' : '' }}>Jain</option>
                    <option value="Others" {{ old('religion', $personalDetail->religion ?? '') == 'Others' ? 'selected' : '' }}>Others</option>
                </select>
                @error('religion')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Category</label>
                <input type="text" class="form-control" name="category" id="category" value="{{ $user->category ?? '' }}" readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label for="mother_tongue" class="form-label">Mother Tongue</label>
                <select class="form-select" name="mother_tongue" id="mother_tongue" required>
                    <option value="">Select Mother Tongue</option>
                    @php
                        $motherTongues = ['Assamese', 'Bengali', 'Bhojpuri', 'Dogri', 'Gujarati', 'Hindi', 'Kannada', 'Kashmiri', 'Konkani', 'Maithili', 'Malayalam', 'Marathi', 'Nepali', 'Odia', 'Punjabi', 'Rajasthani', 'Santhali', 'Sindhi', 'Sanskrit', 'Tamil', 'Telugu', 'Urdu','Others'];
                    @endphp
                    @foreach ($motherTongues as $tongue)
                        <option value="{{ $tongue }}" {{ old('mother_tongue', $personalDetail->mother_tongue ?? '') == $tongue ? 'selected' : '' }}>{{ $tongue }}</option>
                    @endforeach
                </select>
                @error('mother_tongue')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label d-block">Nationality</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="nationality" id="nationality_indian" value="Indian" {{ old('nationality', $personalDetail->nationality ?? '') == 'Indian' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="nationality_indian">Indian</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="nationality" id="nationality_other" value="Other" {{ old('nationality', $personalDetail->nationality ?? '') == 'Other' ? 'checked' : '' }}>
                    <label class="form-check-label" for="nationality_other">Other</label>
                </div>
                @error('nationality')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
                @if ($errors->has('nationality'))
    <script>
        alert("{{ $errors->first('nationality') }}");
    </script>
@endif
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label d-block">Person with Disability (PwD)</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="pwd" id="pwd_yes" value="Yes"
                        {{ $user->pwd  === 'Yes' ? 'checked' : '' }} disabled>
                    <label class="form-check-label" for="pwd_yes">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="pwd" id="pwd_no" value="No"
                        {{ $user->pwd === 'No' ? 'checked' : '' }} disabled>
                    <label class="form-check-label" for="pwd_no">No</label>
                </div>
                @error('pwd')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
            

        </div>

        <div class="d-flex justify-content-end p-3">
            <button type="submit" class="btn btn-primary ">Save & Next</button>
        </div>
    </form>
</div>
<script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
<script>
    /*function blockNumbersInput(selector, fieldLabel) {
        const input = document.querySelector(selector);
        input.addEventListener('input', function (e) {
            let originalValue = input.value;
            let newValue = originalValue.replace(/[0-9]/g, '');
            if (originalValue !== newValue) {
                alert('Numbers are not allowed in ' + fieldLabel);
                input.value = newValue;
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        blockNumbersInput('#father_name', "Father's Name");
        blockNumbersInput('#mother_name', "Mother's Name");
    });*/

    // only letters and space for board_university and gate_subject
    $(document).ready(function () {
    // Allow only letters and spaces for names
    $('#father_name , #mother_name').on('input', function () {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
    });
});

    document.addEventListener('DOMContentLoaded', function () {
        const indianRadio = document.getElementById('nationality_indian');
        const otherRadio = document.getElementById('nationality_other');

        otherRadio.addEventListener('change', function () {
            if (this.checked) {
                alert('Only Indian nationals are eligible.');
                indianRadio.checked = true;
            }
        });
    });
    
    let oldQualification = @json(old('qualification', $personalDetail->qualification ?? ''));
    let oldFellowship = @json(old('fellowship', $personalDetail->fellowship ?? ''));
    window.onload = function() {
    document.getElementById("applied_for_category").dispatchEvent(new Event('change'));
};

    document.getElementById("applied_for_category").onchange = event => {
    let qualification = document.getElementById("qualification");
    let fellowship = document.getElementById("fellowship");
    let applied_for_category = event.target.value;

    let qualOptions = '';
    let fellowOptions = '';

    if (applied_for_category === "Category A") {
        qualOptions = ['M.Sc/Integ. M.Sc','M.Sc(Material Science/Material Science in Engg.)']; 
        fellowOptions = ['Direct Ph.D'];
    } else if (applied_for_category === "Category B" || applied_for_category === "Category D") {
        qualOptions = ['M.E/M.Tech'];
        fellowOptions = ['Direct Ph.D'];
    } else if (applied_for_category === "Category C") {
        qualOptions = ['B.E/B.Tech/B.Sc Engg/B.Sc [Tech]'];
        fellowOptions = ['Integrated Ph.D(single degree)' , 'Integrated Ph.D(double degree)'];
    }

    qualification.innerHTML = `<option value="">Select option</option>` + 
        qualOptions.map(q => `<option ${q === oldQualification ? 'selected' : ''}>${q}</option>`).join('');

    fellowship.innerHTML = `<option value="">Select option</option>` + 
        fellowOptions.map(f => `<option ${f === oldFellowship ? 'selected' : ''}>${f}</option>`).join('');
        
        qualification.onchange = () => {
    const selectedQualification = qualification.value;
    let updatedFellowOptions = [];

    if (selectedQualification === 'M.Sc(Material Science/Material Science in Engg.)') {
        updatedFellowOptions = ['Integrated Ph.D(single degree)' , 'Integrated Ph.D(double degree)'];
    } else {
        updatedFellowOptions = fellowOptions; // fallback to the default options
    }

    fellowship.innerHTML = `<option value="">Select option</option>` + 
        updatedFellowOptions.map(f => `<option value="${f}">${f}</option>`).join('');
};
};
</script>

