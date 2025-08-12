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
        .flex-container {
            width: 95%;
            margin: 20px auto;
            padding: 10px;
            border: 1px solid #ccc;
        }
        h5 {
            font-size: 1.2em;
            margin-top: 15px;
            margin-bottom: 10px;
        }
        .table th, .table td {
            padding: 0.5rem;
            font-size: 0.9em;
        }
        
        /*@media print {
            .no-print {
                display: none;
            }
        }*/
        @page {
    margin: 10mm; /* Adjust this as needed */
    size: A4 portrait;
}

        @media print {
    .application-print-area {
        width: 100%;
    }
    .container {
        width: 100% !important;
        max-width: 100% !important;
        padding: 2mm !important;
        margin: 0 !important;
    }
    h5 {
        font-size: 1.1em;
        margin-top: 10px;
        margin-bottom: 5px;
    }

    table {
        width: 100% !important;
        border-collapse: collapse;
        margin-bottom: 10px; 
    }

    th,
    td {
        padding: 4px;
        font-size: 0.8em; 
        border: 1px solid #ccc;
    }

    .no-print {
        display: none !important;
    }
    
}
       /* @media print {
    body {
        font-size: 10pt;
    }
    .flex-container {
        border: 1px solid #ccc;
        padding: 10mm;
        margin: 0;
        width: 100%;
    }

    h5 {
        font-size: 1.1em;
        margin-top: 10px;
        margin-bottom: 5px;
    }

    table {
        width: 100% !important;
        border-collapse: collapse;
        margin-bottom: 10px; 
    }

    th,
    td {
        padding: 4px;
        font-size: 0.8em; 
        border: 1px solid #ccc;
    }

    .no-print {
        display: none !important;
    }

    @page {
        margin: 5mm; 
        size: auto; 
    }

    tr {
        page-break-inside: avoid;
    }
}*/
       
    </style>
</head>
<body>

<div class="application-print-area">

<div class="container mt-4 mb-4 p-2 border">

    <div class="row mb-3">
        <div class="col-sm-2 text-first">
        <img src="{{ asset('img/igcar.png') }}" alt="IGCAR Logo" class="header-logo">
        </div>
        <div class="col-sm-7 text-center">
        
            <h4 class="text-uppercase mb-1"><strong>INDIRA GANDHI CENTRE FOR ATOMIC RESEARCH</strong></h4>
            <p class="mb-1"><strong>Department of Atomic Energy</strong></p>
            <p class="small">JRF Exam Application Form</p>
        </div>
        <div class="col-sm-3 text-end">
            @if($uploadDetail && $uploadDetail->photo)
                <img src="{{ asset('storage/' . $uploadDetail->photo) }}" alt="Photo" width="120" class="img-thumbnail mb-1">
            @endif
            
        </div>
    </div>

    <hr>

    <div class="row mb-2">
        <div class="col-md-6"></div>
        <div class="col-md-6 text-end"><strong>Date of Application:</strong>{{ $personalDetail->updated_at ? $personalDetail->updated_at->format('d-m-Y') : '-' }} <!--{{ \Carbon\Carbon::now()->format('d/m/Y') }}--></div>
    </div>

    <h5 class="mt-4"><strong>Personal Details</strong></h5>
    <table class="table table-bordered">
        <tr>
            <th>Full Name (as per Qualifying Degree)</th>
            <td>{{ $user->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Application No</th>
            <td>{{ $user->application_no ?? '-' }}</td>
        </tr>
        <tr>
            <th>Gender</th>
            <td>{{ $user->gender ?? '-' }}</td>
        </tr>
        <tr>
            <th>Date of Birth</th>
            <td>{{ \Carbon\Carbon::parse($user->date_of_birth)->format('d/m/Y') }}</td>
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
        <tr>
            <th>Applied For Category</th>
            <td>{{ $personalDetail->applied_for_category ?? '-' }}</td>
        </tr><tr>
            <th>Qualification</th>
            <td>{{ $personalDetail->qualification ?? '-' }}</td>
        </tr><tr>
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
        <h5 class="mt-4"><strong>Address Details</strong></h5>
        <table class="table table-bordered">
        <tr>
            <th>Correspondence Address</th>
            <td>
                {{ $addressDetail->correspondence_address_line_1 ?? '-' }},
                {{ $addressDetail->correspondence_address_line_2 }}<br>
                {{ $addressDetail->correspondence_city ?? '-' }}, {{ $addressDetail->correspondence_state ?? '-' }} - {{ $addressDetail->correspondence_pin_code ?? '-' }}
            </td>
            <th>Permanent Address</th>
            <td>
                {{ $addressDetail->permanent_address_line_1 ?? '-' }},
                {{ $addressDetail->permanent_address_line_2 }}<br>
                {{ $addressDetail->permanent_city ?? '-' }}, {{ $addressDetail->permanent_state ?? '-' }} - {{ $addressDetail->permanent_pin_code ?? '-' }}
            </td>
        </tr>
    </table>

    <h5 class="mt-4"><strong>Educational Details</strong></h5>
    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr>
                <th>Degree</th>
                <th>Discipline</th>
                <th>Ancillary Subject</th>
                <th>Institute</th>
                <th>Board/University</th>
                <th>Passing year</th>
                <th>Aggregate Percentage</th>
            </tr>
        </thead>
        <tbody>
        @if ($educationDetails->isNotEmpty())
            @foreach ($educationDetails as $education)
                <tr>
                    <td>{{ $education->degree ?? 'Degree' }}</td>
                    <td>{{ $education->discipline ?? '-' }}</td>
                    <td>{{ $education->ancillary_subject ?? '-' }}</td>
                    <td>{{ $education->institute ?? '-' }}</td>
                    <td>{{ $education->board_university ?? '-' }}</td>
                    <td>{{ $education->passing_month_year ?? '-' }}</td>
                    <td>{{ $education->aggregate ?? '-' }}</td>
                </tr>
            @endforeach
        @else
            <tr><td colspan="8" class="text-center">No education details available.</td></tr>
        @endif
        </tbody>
    </table>
    @if($gateDetail && ($gateDetail->has_gate_score || $gateDetail->has_ugc_score || $gateDetail->has_jest_score))
        @if($gateDetail->has_gate_score === 1)
        <h5 class="mt-4"><strong>Gate Score Details</strong></h5>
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
        <h5 class="mt-4">UGC Score Details<strong></strong></h5>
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
        <h5 class="mt-4"><strong>JEST Score Details</strong></h5>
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

    <h5 class="mt-4"><strong>Experience Details</strong></h5>
    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr>
                <th>Employer Name</th>
                <th>Organization Type</th>
                <th>Post Held</th>
                <th>Total Experience (in months)</th>
                <th>Nature of Work</th>
            </tr>
        </thead>
        <tbody>
            @if ($experienceDetails->isNotEmpty())
                @foreach ($experienceDetails as $experience)
                    <tr>
                        <td>{{ $experience->employer_name ?? '-' }}</td>
                        <td>{{ $experience->organization_type ?? '-' }}</td>
                        <td>{{ $experience->post_held ?? '-' }}</td>
                        <td>{{ $experience->total_experience ?? '-' }}</td>
                        <td>{{ $experience->nature_of_duties ?? '-' }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                </tr>
            @endif
        </tbody>
    </table>
    <h5 class="mt-4"><strong>Preferred exam centre</strong></h5>
    <table class="table table-bordered">
        <tr>
            <th>Preferred exam centre</th>
            <td>{{$personalDetail->exam_center_1}}</td>
        </tr>
    </table>

    <div>
        <h5 class="mt-4"><strong>Declaration by the Candidate</strong></h5>
        <p>(i)I hereby declare that I am eligible to apply for the post as specified in the Advertisement / Internal Circular /
Corrigendum.</p>
<p>(ii) I hereby declare that all statements made in the application are true to the best of my knowledge and belief.</p>
<p>(iii) I am aware that my application is liable to be rejected if the information given above is incomplete or incorrect.</p>

<div class="row mt-4">
    <div class="col-sm-6">
    <p>Date: ..........................</p>
    <p>Place: ..........................</p>
    </div>
    <div class="col-sm-6 text-end">
    @if($uploadDetail && $uploadDetail->signature)
                <img src="{{ asset('storage/' . $uploadDetail->signature) }}" alt="Signature" width="120" class="img-thumbnail">
                <p>(Signature of the Candidate)</p>
            @endif
    </div>
</div>
             
    </div>

<div class="text-center justify-content-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary">🖨️ Print Application Form</button>
        <a href="{{ route('welcome') }}" class="btn btn-secondary">
            Go Back to Home
        </a>
    </div>

</div>
</div>
</body>
</html>