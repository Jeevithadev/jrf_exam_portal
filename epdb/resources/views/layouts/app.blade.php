<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    
    <!-- Bootstrap CSS -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
   <!-- Bootstrap Icons via CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    

    <!-- Vite -->
   <!--@vite(['resources/css/app.css', 'resources/js/app.js'])-->
   
    @stack('styles')
    
</head>
<body class="d-flex flex-column min-vh-100">
    

    @include('layouts.header')
    @include('layouts.nav')

    <main class="flex-grow-1 py-4">
        <div class="container-fluid">
            @yield('content')
        </div>
    </main>
   

    @include('layouts.footer')

    <!-- Scripts -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <!--@if (session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif

@if (session('error'))
    <script>
        alert("{{ session('error') }}");
    </script>
@endif-->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ua = navigator.userAgent;
        const outdated = () => {
            alert("Your browser version is not supported. Please use the latest version of Chrome, Firefox, Edge, or Safari for the best experience.");
        };

        // Detect outdated browsers (simplified check)
        const isOutdated = () => {
            const outdatedBrowsers = [
                { name: "Chrome", version: 50 },
                { name: "Firefox", version: 50 },
                { name: "Safari", version: 10 },
                { name: "Edg", version: 70 }, // Edge uses 'Edg' in userAgent
                { name: "OPR", version: 56 },     // Opera uses "OPR" in UA string
            ];

            for (const browser of outdatedBrowsers) {
                const regex = new RegExp(`${browser.name}/(\\d+)`, 'i');
                const match = ua.match(regex);
                if (match && parseInt(match[1]) < browser.version) {
                    return true;
                }
            }

            return false;
        };

        if (isOutdated()) {
            outdated();
        }
    });
</script>
    @stack('scripts')
 

</body>
</html>
