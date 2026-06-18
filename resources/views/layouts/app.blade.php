<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Pontremoli Francigena Half Marathon' }}</title>
    <meta name="description" content="{{ $description ?? 'Pontremoli Francigena Half Marathon: camminata podistica non competitiva sulla Via Francigena, con arrivo a Pontremoli.' }}">
    @isset($canonical)
        <link rel="canonical" href="{{ $canonical }}">
    @endisset
    <link rel="icon" type="image/png" href="https://www.pontremolifhm.it/assets/images/favicon.png">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'Pontremoli Francigena Half Marathon' }}">
    <meta property="og:description" content="{{ $description ?? 'Pontremoli Francigena Half Marathon: camminata podistica non competitiva sulla Via Francigena, con arrivo a Pontremoli.' }}">
    <meta property="og:url" content="{{ $canonical ?? url()->current() }}">
    <meta property="og:image" content="https://www.pontremolifhm.it/assets/images/logo.jpg">
    <meta property="og:locale" content="it_IT">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'Pontremoli Francigena Half Marathon' }}">
    <meta name="twitter:description" content="{{ $description ?? 'Pontremoli Francigena Half Marathon: camminata podistica non competitiva sulla Via Francigena, con arrivo a Pontremoli.' }}">
    <meta name="twitter:image" content="https://www.pontremolifhm.it/assets/images/logo.jpg">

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
