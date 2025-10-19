<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? config('app.name', 'Undangan Digital') }}</title>
        @if(! empty($metaDescription))
            <meta name="description" content="{{ $metaDescription }}">
        @endif
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <main>
            {{ $slot }}
        </main>
        @livewireScripts
    </body>
</html>
