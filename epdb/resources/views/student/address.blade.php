<div class="container bg-light">
    <h3 class="mb-4">Address Details</h3>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('student.form.save', ['step' => $step]) }}" method="POST">
        @csrf
        <div class="row">
            @php
                $states = ['Andaman and Nicobar Islands', 'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Chandigarh', 'Dadra and Nagar Haveli and Daman and Diu', 'Delhi', 'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Lakshadweep', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Puducherry', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal'];
            @endphp

            <div class="col-md-6">
                <h5 class="mb-5">Correspondence Address</h5>
                <div class="mb-3 pt-2 row">
                    <label for="correspondence_address_line_1" class="col-sm-4 col-form-label">Address Line 1 <span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control @error('correspondence_address_line_1') is-invalid @enderror" name="correspondence_address_line_1" id="correspondence_address_line_1" value="{{ old('correspondence_address_line_1', $addressDetail->correspondence_address_line_1 ?? '') }}" required>
                        @error('correspondence_address_line_1') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="correspondence_address_line_2" class="col-sm-4 col-form-label">Address Line 2 (Optional)</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control @error('correspondence_address_line_2') is-invalid @enderror" name="correspondence_address_line_2" id="correspondence_address_line_2" value="{{ old('correspondence_address_line_2', $addressDetail->correspondence_address_line_2 ?? '') }}">
                        @error('correspondence_address_line_2') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="correspondence_city" class="col-sm-4 col-form-label">City <span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control @error('correspondence_city') is-invalid @enderror" name="correspondence_city" id="correspondence_city" value="{{ old('correspondence_city', $addressDetail->correspondence_city ?? '') }}" required>
                        @error('correspondence_city') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="correspondence_state" class="col-sm-4 col-form-label">State <span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                        <select class="form-select @error('correspondence_state') is-invalid @enderror" name="correspondence_state" id="correspondence_state" required>
                            <option value="">Select State</option>
                            @foreach ($states as $stateOption)
                                <option value="{{ $stateOption }}" {{ old('correspondence_state', $addressDetail->correspondence_state ?? '') == $stateOption ? 'selected' : '' }}>{{ $stateOption }}</option>
                            @endforeach
                        </select>
                        @error('correspondence_state') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="correspondence_pin_code" class="col-sm-4 col-form-label">Pin Code <span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control @error('correspondence_pin_code') is-invalid @enderror" oninput="this.value = this.value.slice(0,6)" name="correspondence_pin_code" id="correspondence_pin_code" value="{{ old('correspondence_pin_code', $addressDetail->correspondence_pin_code ?? '') }}" required>
                        @error('correspondence_pin_code') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="correspondence_country" class="col-sm-4 col-form-label">Country <span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control @error('correspondence_country') is-invalid @enderror" name="correspondence_country" id="correspondence_country" value="{{ 'India' }}" readonly>
                        @error('correspondence_country') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mb-5"></div>
            </div>

            <div class="col-md-6">
                <h5 class="mb-3">Permanent Address</h5>
                <input type="hidden" id="same_as_corres" value="{{ old('same_as_correspondence', $addressDetail->same_as_correspondence ?? '') }}">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="same_as_correspondence" name="same_as_correspondence" {{ old('same_as_correspondence', $addressDetail->same_as_correspondence ?? '') ? 'checked' : '' }}>
                    <label class="form-check-label" for="same_as_correspondence">Same as Correspondence Address</label>
                </div>

                <div id="permanent_address_fields">
                    <div class="mb-3 row">
                        <label for="permanent_address_line_1" class="col-sm-4 col-form-label">Address Line 1 <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control @error('permanent_address_line_1') is-invalid @enderror" name="permanent_address_line_1" id="permanent_address_line_1" value="{{ old('permanent_address_line_1', $addressDetail->permanent_address_line_1 ?? '') }}" required>
                            @error('permanent_address_line_1') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="permanent_address_line_2" class="col-sm-4 col-form-label">Address Line 2 (Optional)</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control @error('permanent_address_line_2') is-invalid @enderror" name="permanent_address_line_2" id="permanent_address_line_2" value="{{ old('permanent_address_line_2', $addressDetail->permanent_address_line_2 ?? '') }}">
                            @error('permanent_address_line_2') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="permanent_city" class="col-sm-4 col-form-label">City <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control @error('permanent_city') is-invalid @enderror" name="permanent_city" id="permanent_city" value="{{ old('permanent_city', $addressDetail->permanent_city ?? '') }}" required>
                            @error('permanent_city') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="permanent_state" class="col-sm-4 col-form-label">State <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <select class="form-select @error('permanent_state') is-invalid @enderror" name="permanent_state" id="permanent_state" required>
                                <option value="">Select State</option>
                                @foreach ($states as $stateOption)
                                    <option value="{{ $stateOption }}" {{ old('permanent_state', $addressDetail->permanent_state ?? '') == $stateOption ? 'selected' : '' }}>{{ $stateOption }}</option>
                                @endforeach
                            </select>
                            @error('permanent_state') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="permanent_pin_code" class="col-sm-4 col-form-label">Pin Code <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control @error('permanent_pin_code') is-invalid @enderror" oninput="this.value = this.value.slice(0,6)" name="permanent_pin_code" id="permanent_pin_code" value="{{ old('permanent_pin_code', $addressDetail->permanent_pin_code ?? '') }}" required>
                            @error('permanent_pin_code') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="permanent_country" class="col-sm-4 col-form-label">Country <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control @error('permanent_country') is-invalid @enderror" name="permanent_country" id="permanent_country" value="{{ 'India' }}" readonly>
                            @error('permanent_country') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-md-12 d-flex justify-content-between p-3">
            <a href="{{ route('student.form.show', 'education') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Save & Next</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sameAsCorres = $('#same_as_corres').val().trim();
        const checkbox = document.getElementById('same_as_correspondence');
        const fields = {
            correspondence: {
                line1: document.getElementById('correspondence_address_line_1'),
                line2: document.getElementById('correspondence_address_line_2'),
                city: document.getElementById('correspondence_city'),
                state: document.getElementById('correspondence_state'),
                pincode: document.getElementById('correspondence_pin_code')
            },
            permanent: {
                line1: document.getElementById('permanent_address_line_1'),
                line2: document.getElementById('permanent_address_line_2'),
                city: document.getElementById('permanent_city'),
                state: document.getElementById('permanent_state'),
                pincode: document.getElementById('permanent_pin_code')
            }
        };

        function togglePermanentAddress(copy) {
            if (copy) {
                fields.permanent.line1.value = fields.correspondence.line1.value;
                fields.permanent.line2.value = fields.correspondence.line2.value;
                fields.permanent.city.value = fields.correspondence.city.value;
                fields.permanent.state.value = fields.correspondence.state.value;
                fields.permanent.pincode.value = fields.correspondence.pincode.value;

                // Optional: disable permanent fields
                for (let key in fields.permanent) {
                    fields.permanent[key].readOnly = true;
                }
            } else {

                // Enable editing
                for (let key in fields.permanent) {
                    fields.permanent[key].readOnly = false;
                }

                if(!sameAsCorres){
                    // Clear permanent address fields when unchecking
                fields.permanent.line1.value = '';
                fields.permanent.line2.value = '';
                fields.permanent.city.value = '';
                fields.permanent.state.value = '';
                fields.permanent.pincode.value = '';
            }
            else{
                // Enable editing
                for (let key in fields.permanent) {
                    fields.permanent[key].readOnly = false;
                }
            }
            }
        }

        // Initial check on page load
        togglePermanentAddress(checkbox.checked);

        checkbox.addEventListener('change', function () {
            togglePermanentAddress(this.checked);
        });


        $(document).ready(function () {
    
    // Allow only letters and spaces for names
    $('#correspondence_city , #correspondence_state, #correspondence_country, #permanent_city, #permanent_state, #permanent_country').on('input', function () {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
    });
    //only numbers
    $('#correspondence_pin_code, #permanent_pin_code').on('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '');
});

// Allow only letters numbers and spaces for namese
$('#correspondence_address_line_1 , #correspondence_address_line_2, #permanent_address_line_1, #permanent_address_line_2').on('input', function () {
        this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '');
    });

});

    });
</script>
