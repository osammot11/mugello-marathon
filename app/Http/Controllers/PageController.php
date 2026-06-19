<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Throwable;

class PageController extends Controller
{
    private const PAGES = [
        '' => [
            'view' => 'pages.home',
            'title' => 'Maratona del Mugello 2026',
            'description' => 'Maratona del Mugello 2026: 52a edizione della maratona più antica d’Italia, con Maratona e Mezza Mugello Marathon a Borgo San Lorenzo.',
            'canonical' => 'https://www.maratonamugello.it/',
            'bodyClass' => 'home-page',
        ],
        'contattaci' => [
            'view' => 'pages.contattaci',
            'title' => 'Contatti | Maratona del Mugello 2026',
            'description' => 'Contatta lo staff della Maratona del Mugello per informazioni su iscrizioni, programma e organizzazione.',
            'canonical' => 'https://www.maratonamugello.it/contatti',
        ],
        'contatti' => [
            'view' => 'pages.contattaci',
            'title' => 'Contatti | Maratona del Mugello 2026',
            'description' => 'Contatta lo staff della Maratona del Mugello per informazioni su iscrizioni, programma e organizzazione.',
            'canonical' => 'https://www.maratonamugello.it/contatti',
        ],
        'cookie-policy' => [
            'view' => 'pages.cookie-policy',
            'title' => 'Cookie Policy | Maratona del Mugello',
            'description' => 'Informativa sull\'uso dei cookie tecnici e di preferenza del sito Maratona del Mugello.',
            'canonical' => 'https://www.maratonamugello.it/cookie-policy',
        ],
        'partnership' => [
            'view' => 'pages.partnership',
            'title' => 'Partner | Maratona del Mugello 2026',
            'description' => 'Pagina partner della Maratona del Mugello 2026.',
            'canonical' => 'https://www.maratonamugello.it/partnership',
        ],
        'privacy-policy' => [
            'view' => 'pages.privacy-policy',
            'title' => 'Privacy Policy | Maratona del Mugello',
            'description' => 'Informativa privacy per iscrizioni e contatti del sito Maratona del Mugello.',
            'canonical' => 'https://www.maratonamugello.it/privacy-policy',
        ],
        'regolamento' => [
            'view' => 'pages.regolamento',
            'title' => 'Regolamento | Maratona del Mugello 2026',
            'description' => 'Regolamento sintetico della Maratona del Mugello: partecipazione, biglietti, responsabilità, distanze e indicazioni utili.',
            'canonical' => 'https://www.maratonamugello.it/regolamento',
        ],
        'termini-condizioni' => [
            'view' => 'pages.regolamento',
            'title' => 'Regolamento | Maratona del Mugello 2026',
            'description' => 'Regolamento sintetico della Maratona del Mugello: partecipazione, biglietti, responsabilità, distanze e indicazioni utili.',
            'canonical' => 'https://www.maratonamugello.it/regolamento',
        ],
    ];

    private const HOME_ALIASES = [
        'come-arrivare',
        'gallery',
        'orario',
        'percorsi',
        'ricettivita',
        'styleguide',
    ];

    public function show(?string $slug = ''): Response
    {
        $slug = trim((string) $slug, '/');
        $slug = Str::replaceEnd('.php', '', $slug);

        if (in_array($slug, self::HOME_ALIASES, true)) {
            $slug = '';
        }

        abort_unless(array_key_exists($slug, self::PAGES), 404);

        $page = self::PAGES[$slug];
        $data = [
            'title' => $page['title'],
            'description' => $page['description'],
            'canonical' => $page['canonical'],
            'bodyClass' => $page['bodyClass'] ?? '',
        ];

        if ($page['view'] === 'pages.home') {
            try {
                $data['totalIscritti'] = Ticket::whereNotNull('unique_ticket_code')->count();
            } catch (Throwable $e) {
                $data['totalIscritti'] = 0;
            }
        }

        return response()->view($page['view'], $data);
    }
}
