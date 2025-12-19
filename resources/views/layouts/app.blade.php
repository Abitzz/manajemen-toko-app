<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Tailwind Browser v4 --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>@yield('title')</title>
</head>
<body class="bg-gray-100 text-gray-900">

    {{-- HEADER --}}
    @include('layouts.partials.header')

    <div class="main-wrapper flex min-h-screen">

        {{-- SIDEBAR --}}
        @include('layouts.partials.sidebar')

        {{-- CONTENT --}}
        <main class="p-5 w-full">
            @yield('content')
        </main>

    </div>

    {{-- FOOTER --}}
    @include('layouts.partials.footer')

</body>
</html>
