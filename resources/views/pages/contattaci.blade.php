@extends('layouts.app')

@section('content')
    <main>
        <section>
            <h1>Contatti</h1>
            <p class="top-margin-large">Per informazioni su iscrizioni, percorsi, navette e aspetti organizzativi puoi scrivere allo staff della Pontremoli Francigena Half Marathon.</p>
            <a href="mailto:iscrizioni@pontremolifhm.it" class="btn top-margin-xl mobile-fullwidth">Scrivici</a>
        </section>

        <section class="grid-3">
            <div class="card">
                <h2>Email</h2>
                <p class="top-margin-large"><a class="hyperlink" href="mailto:iscrizioni@pontremolifhm.it">iscrizioni@pontremolifhm.it</a></p>
            </div>
            <div class="card">
                <h2>Info telefoniche</h2>
                <p class="top-margin-large">Antonio 345.7074484<br>Luca 366.5378292</p>
            </div>
            <div class="card">
                <h2>Luogo evento</h2>
                <p class="top-margin-large">Pontremoli, Lunigiana.</p>
            </div>
        </section>
    </main>
@endsection
