<div class="container bg-light p-4">
    <div class="bg-white p-8 rounded-lg shadow-md text-center w-4/5 max-w-md">
        <h2 class="text-2xl font-semibold text-green-600 mb-4">Application Submitted Successfully!</h2>
        <p class="text-gray-700 mb-6">Your application has been submitted and is under review.  Your Application No. is: <span class="font-semibold text-blue-600">{{ $user->application_no ?? 'N/A' }}</span></p>
        <a href="{{ route('student.print') }}" class="btn btn-success">  Print Application Form
        </a>
        <p class="mt-4 text-gray-500 text-sm">You can print this form for your records.</p>
    </div>
</div>

<script>
    window.addEventListener('popstate', function () {
        window.location.href = "{{ route('welcome') }}";
    });
</script>