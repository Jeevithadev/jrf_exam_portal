@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="height: 60vh;">
    <div class="card bg-success text-white" style="width: 30rem;">
        <div class="card-body text-center">
            
            <p><strong>{{ __("You're logged in! Click Home") }} </strong></p>
        </div>
    </div>
</div>
@endsection
