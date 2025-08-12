@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2">
                <div class="list-group">
                    <a href="{{ route('student.form.show', 'personal') }}"
                       class="list-group-item list-group-item-action
                       {{ $step === 'personal' ? 'active' : '' }}
                       {{ $personalVerified && $step !== 'personal' ? 'list-group-item-success' : '' }}
                       {{ $declarationSaved || $step === 'printform' ? 'disabled link-finished' : '' }}">
                        1. Personal Info
                    </a>
                    <a href="{{ $personalVerified ? route('student.form.show', 'education') : '#' }}"
                       class="list-group-item list-group-item-action
                       {{ $step === 'education' ? 'active' : '' }}
                       {{ !$personalVerified && $step !== 'education' ? 'disabled list-group-item-secondary' : '' }}
                       {{ $educationVerified && $step !== 'education' ? 'list-group-item-success' : '' }}
                       {{ $declarationSaved || $step === 'printform' ? 'disabled link-finished' : '' }}">
                        2. Education
                    </a>
                    <a href="{{ $educationVerified ? route('student.form.show', 'address') : '#' }}"
                       class="list-group-item list-group-item-action
                       {{ $step === 'address' ? 'active' : '' }}
                       {{ !$educationVerified && $step !== 'address' ? 'disabled list-group-item-secondary' : '' }}
                       {{ $addressVerified && $step !== 'address' ? 'list-group-item-success' : '' }}
                       {{ $declarationSaved || $step === 'printform' ? 'disabled link-finished' : '' }}">
                        3. Address
                    </a>
                    <a href="{{ $addressVerified ? route('student.form.show', 'uploads') : '#' }}"
                       class="list-group-item list-group-item-action
                       {{ $step === 'uploads' ? 'active' : '' }}
                       {{ !$addressVerified && $step !== 'uploads' ? 'disabled list-group-item-secondary' : '' }}
                        {{ $uploadVerified && $step !== 'uploads' ? 'list-group-item-success' : '' }}
                        {{ $declarationSaved || $step === 'printform' ? 'disabled link-finished' : '' }}">
                        4. Uploads
                    </a>
                    <a href="{{ $uploadVerified ? route('student.form.show', 'finalsubmit') : '#' }}"
                        class="list-group-item list-group-item-action
                        {{ $step === 'finalsubmit' ? 'active' : '' }}
                        {{ !$uploadVerified && $step !== 'finalsubmit' ? 'disabled list-group-item-secondary' : '' }}
                        {{ $declarationSaved && $step !== 'finalsubmit' ? 'list-group-item-success' : '' }}
                        {{ $declarationSaved || $step === 'printform' ? 'disabled link-finished' : '' }}">
                            5. Final Submit
                        </a>
                        <a href="{{ $declarationSaved ? route('student.form.show', 'printform') : '#' }}"
                        class="list-group-item list-group-item-action
                        {{ $step === 'printform' ? 'active' : '' }}
                        {{ !$declarationSaved && $step !== 'printform' ? 'disabled list-group-item-secondary' : '' }}">
                            6. Print Application
                        </a>
                        <!--@if($step === 'printform')
                            <a href="{{ route('student.form.show', 'printform') }}" class="list-group-item list-group-item-action active">
                                6. Print Application
                            </a>
                        @else
                            <a href="#" class="list-group-item list-group-item-action disabled list-group-item-secondary">
                                6. Print Application
                            </a>
                        @endif-->
                </div>

                <style>
                    .list-group-item-action {
                        border: 1px solid #e3e6f0;
                        margin-bottom: 5px;
                        border-radius: 5px;
                        transition: background-color 0.3s ease;
                        color: #495057;
                    }

                    .list-group-item.active {
                        background-color: #007bff;
                        color: white;
                        border-color: #007bff;
                    }

                    .list-group-item.disabled {
                        color: #6c757d;
                        background-color: #e9ecef;
                        cursor: not-allowed;
                    }

                    .list-group-item.list-group-item-success {
                        background-color: #28a745;
                        color: white;
                        border-color: #28a745;
                    }
                    .link-finished.disabled{
                        background-color: #28a745;
                        color: white;
                        border-color: #28a745;
                        cursor: not-allowed;
                    }
                </style>
            </div>

            <div class="col-md-10">
                <!--@if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif-->
                <!--@if(session('error'))
                    <script>
                        alert(@json(session('error')));
                    </script>
                @endif-->
                @if (session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif

@if (session('error'))
    <script>
        alert("{{ session('error') }}");
    </script>
@endif
                @if (!$step)
                    @include('student.instruction')
                @elseif($declarationSaved)
                    @include('student.printform')
                @else
                    @includeIf('student.' . $step)
                @endif
            </div>
        </div>
    </div>
@endsection
