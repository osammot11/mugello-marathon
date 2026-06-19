@extends('layouts.app')

@push('head')
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "WebSite",
        "name": "Maratona del Mugello",
        "url": "https://www.maratonamugello.it/",
        "inLanguage": "it"
    }
    </script>

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "SportsEvent",
        "name": "52a Maratona del Mugello 2026",
        "startDate": "2026-09-27T09:15:00+02:00",
        "eventAttendanceMode": "https://schema.org/OfflineEventAttendanceMode",
        "eventStatus": "https://schema.org/EventScheduled",
        "url": "https://www.maratonamugello.it/",
        "description": "La maratona più antica d'Italia: partenza e arrivo in Piazza Dante a Borgo San Lorenzo, tra colline, borghi e paesaggi del Mugello.",
        "location": {
            "@@type": "Place",
            "name": "Piazza Dante",
            "address": {
                "@@type": "PostalAddress",
                "addressLocality": "Borgo San Lorenzo",
                "addressRegion": "Toscana",
                "addressCountry": "IT"
            }
        },
        "organizer": {
            "@@type": "Organization",
            "name": "A.S.D. Maratona Mugello",
            "url": "https://www.maratonamugello.it/"
        }
    }
    </script>
@endpush

@section('content')
    <div class="home-hero">
        <section class="hero-height center-text light-color center-items">
            <h3 class="primary-color">27 settembre 2026 · Borgo San Lorenzo</h3>
            <h1 class="top-margin-large hero-title">Maratona del Mugello</h1>
            <p class="top-margin-large hero-copy">La maratona più antica d'Italia torna in Piazza Dante per la 52a edizione: 42K e 21K tra colline, borghi e scorci toscani da vivere passo dopo passo.</p>
            <a href="/iscrizione" class="btn top-margin-xl">Iscriviti ora</a>
        </section>

        <section>
            <div class="countdown" id="countdown" aria-label="Conto alla rovescia per la Maratona del Mugello 2026">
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
                <h2>La corsa storica nel cuore del Mugello.</h2>
                <p class="top-margin-large">
                    La Maratona del Mugello parte e arriva in Piazza Dante, a Borgo San Lorenzo, e attraversa una vallata fatta di ulivi, vigneti, strade ondulate e paesi che raccontano la Toscana più autentica.
                </p>
                <p class="top-margin-large">
                    L'edizione 2026 affianca alla distanza regina anche la Mezza Mugello Marathon, per aprire la giornata a chi vuole misurarsi con un obiettivo più compatto senza rinunciare allo stesso scenario.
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
                    Le iscrizioni online chiudono giovedi 24 settembre 2026. Se vuoi esserci, <a class="main-text-color" href="/iscrizione">riserva il tuo pettorale</a>.
                </p>
            </div>
        </section>

        <section id="percorsi">
            <h2 class="center-text">Due distanze, una partenza</h2>
            <div class="grid-3 top-margin-xl">
                <div class="card route-card stack-mid">
                    <span class="route-badge route-lungo">42,195 km</span>
                    <h3>Maratona</h3>
                    <p>Il percorso classico della Mugello Marathon, misurato e omologato FIDAL, con partenza e arrivo in Piazza Dante.</p>
                    <a href="/iscrizione?percorso=Maratona" class="btn-3 mobile-fullwidth">Iscriviti</a>
                </div>

                <div class="card route-card stack-mid">
                    <span class="route-badge route-medio">21,097 km</span>
                    <h3>Mezza Mugello Marathon</h3>
                    <p>La 21K per correre il Mugello su una distanza accessibile, con arrivo nella stessa cornice della maratona.</p>
                    <a href="/iscrizione?percorso=Mezza%20Maratona" class="btn-3 mobile-fullwidth">Iscriviti</a>
                </div>

                <div class="card route-card stack-mid">
                    <span class="route-badge route-corto">Piazza Dante</span>
                    <h3>Expo e ritiro pettorali</h3>
                    <p>Il weekend si apre sabato con iscrizioni, ritiro pacco gara e gare giovanili nel centro di Borgo San Lorenzo.</p>
                    <a href="/#programma" class="btn-3 mobile-fullwidth">Programma</a>
                </div>
            </div>
        </section>

        <section class="fhm-band">
            <div>
                <h2>Paesaggio, tradizione e agonismo</h2>
                <p class="top-margin-large">
                    Una manifestazione storica, ma con un racconto più pulito: informazioni essenziali, iscrizione chiara e un'identità cromatica capace di parlare di corsa, colline e Toscana.
                </p>
            </div>
            <a href="/regolamento" class="btn btn-2 top-margin-large mobile-fullwidth">Leggi il regolamento</a>
        </section>

        <section id="programma">
            <h2 class="center-text">Programma manifestazione</h2>
            <div class="grid-3 top-margin-xl">
                <div class="card program-card">
                    <h3>Sabato 26 settembre</h3>
                    <ul class="program-list">
                        <li><strong>14:30</strong> Apertura evento, iscrizioni e ritiro pettorale.</li>
                        <li><strong>15:00</strong> Memorial Tommaso Cavorso e presentazione gare giovanili.</li>
                        <li><strong>18:30</strong> Chiusura iscrizioni del sabato.</li>
                    </ul>
                </div>

                <div class="card program-card">
                    <h3>Domenica 27 settembre</h3>
                    <ul class="program-list">
                        <li><strong>07:00</strong> Ultima possibilità di iscrizione e ritiro pacco gara.</li>
                        <li><strong>08:30</strong> Chiusura iscrizioni e presentazione evento.</li>
                        <li><strong>09:15</strong> Partenza Maratona e Mezza Maratona.</li>
                    </ul>
                </div>

                <div class="card program-card">
                    <h3>Arrivi e premiazioni</h3>
                    <ul class="program-list">
                        <li><strong>10:30</strong> Arrivo primi classificati Mezza Maratona.</li>
                        <li><strong>11:15</strong> Premiazioni vincitori Mezza Maratona.</li>
                        <li><strong>13:00</strong> Premiazioni vincitori 52a Maratona del Mugello.</li>
                    </ul>
                </div>
            </div>
        </section>

        <section>
            <div class="grid-2 top-margin-xl visual-section">
                <img src="/images/francigena/salto.jpg" alt="Atleti in corsa tra paesaggio collinare e strade toscane" loading="lazy" decoding="async">
                <div>
                    <h2>Un weekend a Borgo San Lorenzo</h2>
                    <p class="top-margin-large">L'evento diventa occasione per vivere il centro storico, raggiungere facilmente il Mugello da Firenze e fermarsi in una vallata conosciuta per sport, ospitalità e buon vivere.</p>
                    <a href="/iscrizione" class="btn top-margin-xl mobile-fullwidth">Partecipa</a>
                </div>
            </div>
        </section>

        <section class="faq-section">
            <h2>Domande frequenti</h2>

            <div class="faq-accordion top-margin-xl">
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Quando si svolge la Maratona del Mugello 2026?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="top-margin-large">La manifestazione si svolge domenica 27 settembre 2026, con partenza alle 09:15 da Piazza Dante a Borgo San Lorenzo.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Quali percorsi posso scegliere?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="top-margin-large">Sono disponibili Maratona da 42,195 km e Mezza Mugello Marathon da 21,097 km.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Dove si ritirano pettorale e pacco gara?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p class="top-margin-large">Il ritiro e le ultime iscrizioni sono previsti nello spazio iscrizioni in Piazza Dante, sabato pomeriggio e domenica mattina prima della partenza.</p>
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
