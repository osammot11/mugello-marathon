@extends('layouts.app')

@section('content')
    <main>
        <section>
            <h1>Contatti</h1>
            <p class="top-margin-large">Per informazioni su iscrizioni, programma, ritiro pettorali e aspetti organizzativi puoi scrivere allo staff della Maratona del Mugello.</p>
            <a href="mailto:maratonamugello@gmail.com" class="btn top-margin-xl mobile-fullwidth">Scrivici</a>
        </section>

        <section class="grid-3">
            <div class="card">
                <h2>Email</h2>
                <p class="top-margin-large"><a class="hyperlink" href="mailto:maratonamugello@gmail.com">maratonamugello@gmail.com</a></p>
            </div>
            <div class="card">
                <h2>Info telefoniche</h2>
                <p class="top-margin-large">A.S.D. Maratona Mugello<br>Tel. 389 8739767</p>
            </div>
            <div class="card">
                <h2>Luogo evento</h2>
                <p class="top-margin-large">Piazza Dante, Borgo San Lorenzo (FI).</p>
            </div>
        </section>
    </main>
@endsection
