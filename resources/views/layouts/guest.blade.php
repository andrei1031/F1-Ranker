<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>F1 Ranker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-f1-dark font-rajdhani">

    <div class="f1-bg fixed inset-0 pointer-events-none -z-10"></div>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative z-10">
        <div class="max-w-md w-full space-y-8 px-6">
            <div class="mx-auto flex items-center justify-center h-24 mb-8">
                <x-application-logo class="h-16 w-auto fill-f1-red-500 drop-shadow-2xl animate-race-start" />
            </div>
            {{ $slot }}
        </div>
    </div>
</body>

</html>