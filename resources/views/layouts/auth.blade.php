<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>@yield('title')</title>
</head>
<body>

    {{-- HEADER --}}
    <!-- @include('layouts.partials.header') -->

    {{-- CONTENT --}}
    <main style="padding:20px; width:100%;">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('layouts.partials.footer')

</body>
</html>
