<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Vicino — Il mercato sotto casa')</title>
    <meta name="description" content="@yield('meta_description', 'Compra e vendi vicino a te. Annunci gratuiti, incontri di persona e zero commissioni su Vicino.')">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-cream font-sans text-ink-900">
    <a href="#contenuto" class="sr-only z-[100] rounded-2xl bg-ink-950 px-4 py-3 text-sm font-semibold text-white focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Vai al contenuto</a>

    @include('partials.header')

    <main id="contenuto" class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.flash')

    @stack('modals')
</body>
</html>
