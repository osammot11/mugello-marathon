<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Maratona del Mugello' }}</title>
    <meta name="description" content="{{ $description ?? 'Maratona del Mugello: la maratona più antica d’Italia, con partenza e arrivo in Piazza Dante a Borgo San Lorenzo.' }}">
    @isset($canonical)
        <link rel="canonical" href="{{ $canonical }}">
    @endisset
    <link rel="icon" type="image/png" href="/favicon.ico">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'Maratona del Mugello' }}">
    <meta property="og:description" content="{{ $description ?? 'Maratona del Mugello: la maratona più antica d’Italia, con partenza e arrivo in Piazza Dante a Borgo San Lorenzo.' }}">
    <meta property="og:url" content="{{ $canonical ?? url()->current() }}">
    <meta property="og:image" content="{{ url('/images/francigena/hero-1.jpg') }}">
    <meta property="og:locale" content="it_IT">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'Maratona del Mugello' }}">
    <meta name="twitter:description" content="{{ $description ?? 'Maratona del Mugello: la maratona più antica d’Italia, con partenza e arrivo in Piazza Dante a Borgo San Lorenzo.' }}">
    <meta name="twitter:image" content="{{ url('/images/francigena/hero-1.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/style.css?v=67">
    <link rel="stylesheet" href="/iscritti-home.css?v=1.5">
    @stack('head')
</head>

<body class="has-topbar fhm-theme {{ $bodyClass ?? '' }}">
    <div class="site-header">        
        @include('partials.navbar')
    </div>

    @yield('content')

    @include('partials.footer')
    @include('partials.cookie-banner')

    @stack('scripts')
</body>
</html>
