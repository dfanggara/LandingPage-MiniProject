<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Angga.dev — Software Engineer</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-950 text-slate-100 antialiased">
        @include('partials.landing.background')
        @include('partials.landing.skiplink')

        @include('partials.landing.navbar')

        <main id="home">
            @include('partials.landing.hero')
            @include('partials.landing.about')
            @include('partials.landing.projects')
            @include('partials.landing.contact')
        </main>

        @include('partials.landing.footer')
    </body>
</html>
