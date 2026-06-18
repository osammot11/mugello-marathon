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
            'title' => 'Pontremoli Francigena Half Marathon 2026',
            'description' => 'Pontremoli Francigena Half Marathon 2026: camminata podistica non competitiva sulla Via Francigena con tre percorsi e arrivo a Pontremoli.',
            'canonical' => 'https://www.pontremolifhm.it/',
            'bodyClass' => 'home-page',
        ],
        'contattaci' => [
            'view' => 'pages.contattaci',
            'title' => 'Contatti | Pontremoli FHM 2026',
            'description' => 'Contatta lo staff della Pontremoli Francigena Half Marathon per informazioni su iscrizioni, percorsi e organizzazione.',
            'canonical' => 'https://www.pontremolifhm.it/contatti',
        ],
        'contatti' => [
            'view' => 'pages.contattaci',
            'title' => 'Contatti | Pontremoli FHM 2026',
            'description' => 'Contatta lo staff della Pontremoli Francigena Half Marathon per informazioni su iscrizioni, percorsi e organizzazione.',
            'canonical' => 'https://www.pontremolifhm.it/contatti',
        ],
        'cookie-policy' => [
            'view' => 'pages.cookie-policy',
            'title' => 'Cookie Policy | Pontremoli FHM',
            'description' => 'Informativa sull\'uso dei cookie tecnici e di preferenza del sito Pontremoli FHM.',
            'canonical' => 'https://www.pontremolifhm.it/cookie-policy',
        ],
        'partnership' => [
            'view' => 'pages.partnership',
            'title' => 'Partner | Pontremoli FHM 2026',
            'description' => 'Pagina partner della Pontremoli Francigena Half Marathon 2026.',
            'canonical' => 'https://www.pontremolifhm.it/partnership',
        ],
        'privacy-policy' => [
            'view' => 'pages.privacy-policy',
            'title' => 'Privacy Policy | Pontremoli FHM',
            'description' => 'Informativa privacy per iscrizioni e contatti del sito Pontremoli FHM.',
            'canonical' => 'https://www.pontremolifhm.it/privacy-policy',
        ],
        'regolamento' => [
            'view' => 'pages.regolamento',
            'title' => 'Regolamento | Pontremoli FHM 2026',
            'description' => 'Regolamento sintetico della Pontremoli Francigena Half Marathon: partecipazione, biglietti, responsabilità, percorsi e indicazioni utili.',
            'canonical' => 'https://www.pontremolifhm.it/regolamento',
        ],
        'termini-condizioni' => [
            'view' => 'pages.regolamento',
            'title' => 'Regolamento | Pontremoli FHM 2026',
            'description' => 'Regolamento sintetico della Pontremoli Francigena Half Marathon: partecipazione, biglietti, responsabilità, percorsi e indicazioni utili.',
            'canonical' => 'https://www.pontremolifhm.it/regolamento',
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
