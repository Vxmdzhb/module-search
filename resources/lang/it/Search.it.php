<?php
declare(strict_types=1);

/**
 * Ricerca globale del sito — locale it.
 *
 * Caricato da SiteSearchController tramite load('Search').
 * Le chiavi rispecchiano 1:1 la controparte en (check_lang_parity.php).
 */
return [
    'search.heading'             => 'Cerca',
    'search.query_label'         => 'Termini di ricerca',
    'search.submit'              => 'Cerca',
    'search.type_label'          => 'Cerca in',
    'search.no_results'          => 'Nessun risultato trovato.',
    'search.result_count'        => '{count} risultato/i',

    // Opzioni del menu a tendina per il filtro tipo.
    'search.type_option.all'      => 'Tutto',
    'search.type_option.news'     => 'Notizie',
    'search.type_option.pages'    => 'Pagine',
    'search.type_option.comments' => 'Commenti',
    'search.type_option.board'    => 'Post delle board',

    // Etichette per tipo di risultato (il badge accanto a ogni risultato).
    'search.type.news'     => 'Notizia',
    'search.type.pages'    => 'Pagina',
    'search.type.comments' => 'Commento',
    'search.type.board'    => 'Post',

    // Schede e risultati dei motori.
    'search.tab.site'            => 'Questo sito',
    'search.result_count_about'  => 'Circa {count} risultati',
    'search.unavailable'         => 'Questo motore di ricerca non risponde al momento. Riprova più tardi.',
    'search.prev'                => 'Precedente',
    'search.next'                => 'Successiva',
    'search.more_options'        => 'Altre opzioni',
    'search.more_files'          => 'altri file',
    'search.bangs.heading' => 'Scorciatoie (bang)',
    'search.bangs.intro' => 'Inizia o finisci una ricerca con una di queste per mandarla direttamente lì: "!o forum" cerca "forum" fra i siti onion.',
    'search.bangs.own' => 'Su questo sito',
    'search.bangs.external' => 'Altrove (lasci questo sito)',
];
