<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Laravel App' }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>


<body class="bg-light d-flex flex-column h-100">

    {{-- Navbar Component --}}
        <x-navbar />

    {{-- Content --}}
        <main class="flex-fill">
            <div class="container my-4">
                @yield('content')
            </div>
        </main>

    {{-- Footer Component --}}
        <x-footer />

</body>

</html>
