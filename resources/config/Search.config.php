<?php
declare(strict_types=1);

/**
 * The Search module's settings. Admin → Search edits them.
 *
 * Bangs.external: the external bangs, name => address, where {q} stands for
 * the query (URL-encoded). "!name words" on the Search page goes to that
 * address. The site's own tabs have bangs of their own (!web, !onion, …);
 * see AstrX\Search\Bangs.
 */
return [
    'Bangs' => [
        'external' => [
            'ddg'  => 'https://duckduckgo.com/?q={q}',
            'wp'   => 'https://en.wikipedia.org/w/index.php?search={q}',
            'mj'   => 'https://www.mojeek.com/search?q={q}',
            'mg'   => 'https://marginalia-search.com/search?query={q}',
            'gh'   => 'https://github.com/search?q={q}',
            'arch' => 'https://wiki.archlinux.org/index.php?search={q}',
            'osm'  => 'https://www.openstreetmap.org/search?query={q}',
        ],
    ],
];
