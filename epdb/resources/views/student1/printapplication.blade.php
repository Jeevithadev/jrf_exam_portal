<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Form</title>

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    
    <style>
        body {
            font-family: sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }
        .container {
            width: 90%;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
        }
        h2 {
            font-size: 1.5em;
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        .form-group {
            margin-bottom: 10px;
            display: flex;
            align-items: baseline;
        }
        .label {
            font-weight: bold;
            width: 150px;
            margin-right: 10px;
        }
        .value {
            flex-grow: 1;
        }
        .photo-signature {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }
        .photo-container, .signature-container {
            flex: 1;
        }
        .signature-container {
            text-align: right;
        }
        .signature-placeholder {
            border-bottom: 1px dashed #ccc;
            padding-bottom: 30px;
            margin-top: 10px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 style="text-align: center; font-size: 1.8em; margin-bottom: 20px;">Application Form</h1>

        <h2>1. Personal Information</h2>
        <div class="form-group">
            <div class="label">Name:</div>
            <div class="value">{{ $user->name ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Gender:</div>
            <div class="value">{{ $user->gender ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Date of Birth:</div>
            <div class="value">{{ $user->date_of_birth ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Category:</div>
            <div class="value">{{ $user->category ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">PWD:</div>
            <div class="value">{{ $user->pwd ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Mobile:</div>
            <div class="value">{{ $user->mobile ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Email:</div>
            <div class="value">{{ $user->email ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Applied For Category:</div>
            <div class="value">{{ $personalDetail->applied_for_category ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Qualification:</div>
            <div class="value">{{ $personalDetail->qualification ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Fellowship:</div>
            <div class="value">{{ $personalDetail->fellowship ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Father Name:</div>
            <div class="value">{{ $personalDetail->father_name ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Mother Name:</div>
            <div class="value">{{ $personalDetail->mother_name ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Marital Status:</div>
            <div class="value">{{ $personalDetail->marital_status ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Religion:</div>
            <div class="value">{{ $personalDetail->religion ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Mother Tongue:</div>
            <div class="value">{{ $personalDetail->mother_tongue ?? '-' }}</div>
        </div>
        <div class="form-group">
            <div class="label">Nationality:</div>
            <div class="value">{{ $personalDetail->nationality ?? '-' }}</div>
        </div>

        <h2>2. Education Details</h2>
        @if ($educationDetails->isNotEmpty())
            @foreach ($educationDetails as $education)
                <h3 style="font-size: 1.2em; margin-top: 15px; margin-bottom: 5px;">{{ $education->degree ?? 'Degree' }}</h3>
                <div class="form-group">
                    <div class="label">Discipline:</div>
                    <div class="value">{{ $education->discipline ?? '-' }}</div>
                </div>
                <div class="form-group">
                    <div class="label">Ancillary Subject:</div>
                    <div class="value">{{ $education->ancillary_subject ?? '-' }}</div>
                </div>
                <div class="form-group">
                    <div class="label">Institute:</div>
                    <div class="value">{{ $education->institute ?? '-' }}</div>
                </div>
                <div class="form-group">
                    <div class="label">Board/University:</div>
                    <div class="value">{{ $education->board_university ?? '-' }}</div>
                </div>
                <div class="form-group">
                    <div class="label">Passing year:</div>
                    <div class="value">{{ $education->passing_month_year ?? '-' }}</div>
                </div>
                <div class="form-group">
                    <div class="label">Aggregate:</div>
                    <div class="value">{{ $education->aggregate ?? '-' }}</div>
                </div>
            @endforeach
        @else
            <p>No education details available.</p>
        @endif

        <h2>3. Address Details</h2>
        @if ($addressDetail)
            <h3>Correspondence Address</h3>
            <div class="form-group">
                <div class="label">Address Line 1:</div>
                <div class="value">{{ $addressDetail->correspondence_address_line_1 ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="label">Address Line 2:</div>
                <div class="value">{{ $addressDetail->correspondence_address_line_2 ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="label">City:</div>
                <div class="value">{{ $addressDetail->correspondence_city ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="label">State:</div>
                <div class="value">{{ $addressDetail->correspondence_state ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="label">Pin Code:</div>
                <div class="value">{{ $addressDetail->correspondence_pin_code ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="label">Country:</div>
                <div class="value">{{ $addressDetail->correspondence_country ?? '-' }}</div>
            </div>

            <h3 style="margin-top: 15px;">Permanent Address</h3>
            <div class="form-group">
                <div class="label">Address Line 1:</div>
                <div class="value">{{ $addressDetail->permanent_address_line_1 ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="label">Address Line 2:</div>
                <div class="value">{{ $addressDetail->permanent_address_line_2 ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="label">City:</div>
                <div class="value">{{ $addressDetail->permanent_city ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="label">State:</div>
                <div class="value">{{ $addressDetail->permanent_state ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="label">Pin Code:</div>
                <div class="value">{{ $addressDetail->permanent_pin_code ?? '-' }}</div>
            </div>
            <div class="form-group">
                <div class="label">Country:</div>
                <div class="value">{{ $addressDetail->permanent_country ?? '-' }}</div>
            </div>
        @else
            <p>No address details available.</p>
        @endif

        <h2 style="margin-top: 20px;">4. Uploaded Documents</h2>
        <div class="photo-signature">
            <div class="photo-container">
                <strong>Photo:</strong><br>
                @if ($uploadDetail && $uploadDetail->photo)
                    <img src="{{ asset('storage/' . $uploadDetail->photo) }}" alt="Applicant Photo" style="max-width: 200px; max-height: 200px; border: 1px solid #ccc; margin-top: 5px;">
                @else
                    No photo uploaded.
                @endif
            </div>
            <div class="signature-container">
                <strong>Applicant's Signature:</strong>
                <div class="signature-placeholder">
                    @if ($uploadDetail && $uploadDetail->signature)
                        <img src="{{ asset('storage/' . $uploadDetail->signature) }}" alt="Applicant Signature" style="max-width: 150px; max-height: 50px;">
                    @else
                        (No signature uploaded)
                    @endif
                </div>
                <div style="margin-top: 5px;">(Applicant's Signature)</div>
            </div>
        </div>

        <div class="mt-6 text-center no-print">
            <button onclick="window.print()" class="bg-primary">
                Print Application Form
            </button>
            <a href="{{ route('student.form.show') }}" class="bg-gray">
                Go Back to Edit
            </a>
        </div>
    </div>
</body>
</html>

