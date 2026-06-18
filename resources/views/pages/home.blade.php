@extends('layouts.app')

@push('head')
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "WebSite",
        "name": "Pontremoli Francigena Half Marathon",
        "url": "https://www.pontremolifhm.it/",
        "inLanguage": "it"
    }
    </script>

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "SportsEvent",
        "name": "Pontremoli Francigena Half Marathon 2026",
        "startDate": "2026-06-28",
        "eventAttendanceMode": "https://schema.org/OfflineEventAttendanceMode",
        "eventStatus": "https://schema.org/EventScheduled",
        "url": "https://www.pontremolifhm.it/",
        "description": "Camminata podistica non competitiva sulla Via Francigena, con tre percorsi e arrivo a Pontremoli.",
        "location": {
            "@@type": "Place",
            "name": "Pontremoli",
            "address": {
                "@@type": "PostalAddress",
                "addressLocality": "Pontremoli",
                "addressRegion": "Toscana",
                "addressCountry": "IT"
            }
        },
        "organizer": {
            "@@type": "Organization",
            "name": "ASD Goodbike Pontremoli",
            "url": "https://www.pontremolifhm.it/"
        }
    }
    </script>
@endpush

@section('content')
    <div class="home-hero">
        <section class="hero-height center-text light-color center-items">
            <h3 class="primary-color">28 giugno 2026 · Pontremoli</h3>
            <h1 class="top-margin-large hero-title">Francigena Half Marathon</h1>
            <p class="top-margin-large hero-copy">Camminata podistica non competitiva sulla tappa 22 della Via Francigena, pensata per famiglie, gruppi e camminatori che vogliono godersi luoghi meravigliosi senza l'ansia del cronometro.</p>
            <a href="/iscrizione" class="btn top-margin-xl">Iscriviti ora</a>
        </section>

        <section>
            <div class="countdown" id="countdown" aria-label="Conto alla rovescia per la Pontremoli Francigena Half Marathon 2026">
                <div class="time-box">
                    <h2 id="days">00</h2>
                    <small>Giorni</small>
                </div>
                <div class="time-box">
                    <h2 id="hours">00</h2>
                    <small>Ore</small>
                </div>
                <div class="time-box">
                    <h2 id="minutes">00</h2>
                    <small>Minuti</small>
                </div>
                <div class="time-box">
                    <h2 id="seconds">00</h2>
                    <small>Secondi</small>
                </div>
            </div>
        </section>
    </div>

    <main>
        <section class="grid-2 intro-section">
            <div>
                <h2>La Francigena arriva in piazza.</h2>
                <p class="top-margin-large">
                    La Pontremoli FHM ripercorre il tratto appenninico della Via Francigena, dalle quote di Berceto e della Cisa fino all'arrivo in Piazza della Repubblica.
                </p>
                <p class="top-margin-large">
                    Mulattiere, crinali, boschi, torrenti, ponti medievali e borghi storici accompagnano una giornata costruita per camminare, stare insieme e vivere il territorio.
                </p>
            </div>
            <div class="card">
                <div class="hero-top">


                    <div class="titolo-box center-text" id="titoloBox">
                        <div class="numero iscritti-title">{{ $totalIscritti }}</div>
                        <div class="label iscritti-subtitle">iscritti</div>
                    </div>
                </div>
                <p class="iscritti-paragraph top-margin-large center-text">
                    Le iscrizioni chiudono al raggiungimento dei 1000 partecipanti. Se vuoi esserci, <a class="main-text-color" href="/iscrizione">riserva il tuo posto</a>.
                </p>
            </div>
        </section>

        <section id="percorsi">
            <h2 class="center-text">Tre percorsi, un arrivo</h2>
            <div class="grid-3 top-margin-xl">
                <div class="card route-card stack-mid">
                    <span class="route-badge route-lungo">25 km · D+ 1192</span>
                    <h3>Percorso Lungo</h3>
                    <p>Partenza da Casa Cantoniera Tugo - Berceto: il tracciato completo per attraversare la tappa 22 fino a Pontremoli.</p>
                    <a href="/iscrizione?percorso=Percorso%20Lungo" class="btn-3 mobile-fullwidth">Iscriviti</a>
                </div>

                <div class="card route-card stack-mid">
                    <span class="route-badge route-medio">19,6 km · D+ 820</span>
                    <h3>Percorso Medio</h3>
                    <p>Partenza dal Passo della Cisa, porta della Via Francigena, tra sentieri, ristori e frazioni della Lunigiana.</p>
                    <a href="/iscrizione?percorso=Percorso%20Medio" class="btn-3 mobile-fullwidth">Iscriviti</a>
                </div>

                <div class="card route-card stack-mid">
                    <span class="route-badge route-corto">8,8 km · D+ 350</span>
                    <h3>Percorso Corto</h3>
                    <p>Partenza da Casalina: formato accessibile per famiglie e camminatori che vogliono vivere l'arrivo in città.</p>
                    <a href="/iscrizione?percorso=Percorso%20Corto" class="btn-3 mobile-fullwidth">Iscriviti</a>
                </div>
            </div>
        </section>

        <section class="fhm-band">
            <div>
                <h2>Natura, cammino e accoglienza</h2>
                <p class="top-margin-large">
                    La quota comprende il servizio bus navetta verso il luogo di partenza scelto. Ritrovo e partenze navetta sono previsti presso il giardino del Teatro La Rosa.
                </p>
            </div>
            <a href="/regolamento" class="btn btn-2 top-margin-large mobile-fullwidth">Leggi il regolamento</a>
        </section>

        <section id="programma">
            <h2 class="center-text">Programma manifestazione</h2>
            <div class="grid-3 top-margin-xl">
                <div class="card program-card">
                    <h3>Percorso Lungo</h3>
                    <ul class="program-list">
                        <li><strong>06:00</strong> Ritrovo per Casa Cantoniera Tugo - Berceto.</li>
                        <li><strong>06:30</strong> Partenza bus navetta.</li>
                        <li><strong>07:30</strong> Inizio camminata.</li>
                    </ul>
                </div>

                <div class="card program-card">
                    <h3>Percorso Medio</h3>
                    <ul class="program-list">
                        <li><strong>07:00</strong> Ritrovo per Passo della Cisa.</li>
                        <li><strong>07:40</strong> Partenza bus navetta.</li>
                        <li><strong>08:30</strong> Inizio camminata.</li>
                    </ul>
                </div>

                <div class="card program-card">
                    <h3>Percorso Corto</h3>
                    <ul class="program-list">
                        <li><strong>09:00</strong> Ritrovo per Casalina.</li>
                        <li><strong>09:45</strong> Partenza bus navetta.</li>
                        <li><strong>10:30</strong> Inizio camminata.</li>
                    </ul>
                </div>
            </div>
        </section>

        <section>
            <div class="grid-2 top-margin-xl visual-section">
                <img src="/images/francigena/salto.jpg" alt="Camminatori sui sentieri della Via Francigena verso Pontremoli" loading="lazy" decoding="async">
                <div>
                    <h2>Un weekend a Pontremoli</h2>
                    <p class="top-margin-large">L'evento diventa anche occasione per vivere la città, il Castello del Piagnaro, le attività con Sigeric e l'accoglienza della Lunigiana.</p>
                    <a href="/iscrizione" class="btn top-margin-xl mobile-fullwidth">Partecipa</a>
                </div>
            </div>
        </section>

        <section class="faq-section">
            <h2>Domande frequenti</h2>

            <div class="faq-accordion top-margin-xl">
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Quando si svolge la Pontremoli FHM 2026?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="top-margin-large">La manifestazione si svolge domenica 28 giugno 2026, con arrivo a Pontremoli.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Quali percorsi posso scegliere?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="top-margin-large">Sono disponibili Percorso Lungo da 25 km, Percorso Medio da 19,6 km e Percorso Corto da 8,8 km.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>La navetta è compresa?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="top-margin-large">Sì, la quota comprende il servizio bus navetta verso il luogo di partenza del percorso scelto, previa indicazione in fase di iscrizione.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Come acquisto i biglietti?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="top-margin-large">Puoi completare la tua iscrizione dalla pagina <a href="/iscrizione" class="hyperlink">Iscrizione</a>.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script src="/homepage-countdown.js?v=3.0"></script>
    <script src="/accordion.js"></script>
@endpush
