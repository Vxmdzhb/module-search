<?php
declare(strict_types=1);

namespace AstrX\Search;

use AstrX\Config\InjectConfig;

/**
 * Bangs: a word starting with "!" in a search, at its start or its end, that
 * sends the rest of the query somewhere else.
 *
 *   !w rust borrow checker      the Web tab, searching "rust borrow checker"
 *   tor relays !onion           the Onion tab
 *   !wp Lisbon                  Wikipedia's search, on Wikipedia
 *
 * The site's own tabs answer their key, the key without a final "s"
 * (!torrent), their label (!code) and their first letter when no other tab
 * starts with it. "!site" and "!s" are the built-in "This site" tab. They are
 * worked out by the Search page from the tabs that are switched on.
 *
 * External bangs are a list the admin keeps in Admin → Search: a name and an
 * http(s) address in which {q} stands for the query, URL-encoded. Only these
 * addresses are ever redirected to, so a query cannot send anyone anywhere
 * else. A tab's bang wins over an external one of the same name, and an
 * unknown bang is searched as typed.
 */
final class Bangs
{
    /** What a new site starts with. Admin → Search edits the list. */
    public const array DEFAULTS = [
        'ddg'  => 'https://duckduckgo.com/?q={q}',
        'wp'   => 'https://en.wikipedia.org/w/index.php?search={q}',
        'mj'   => 'https://www.mojeek.com/search?q={q}',
        'mg'   => 'https://marginalia-search.com/search?query={q}',
        'gh'   => 'https://github.com/search?q={q}',
        'arch' => 'https://wiki.archlinux.org/index.php?search={q}',
        'osm'  => 'https://www.openstreetmap.org/search?query={q}',
    ];

    /** The most external bangs kept. */
    public const int MAX = 100;

    private const string NAME = '/^[a-z0-9][a-z0-9_.-]{0,23}$/';

    /** @var array<string,string> */
    private array $external = self::DEFAULTS;

    /** @param array<mixed> $v */
    #[InjectConfig('external')]
    public function setExternal(array $v): void
    {
        $out = [];
        foreach ($v as $name => $url) {
            if (is_string($name) && is_string($url) && count($out) < self::MAX) {
                $name = strtolower(trim($name));
                if (preg_match(self::NAME, $name) === 1 && self::validTemplate($url)) {
                    $out[$name] = trim($url);
                }
            }
        }
        $this->external = $out;
    }

    /** @return array<string,string> name => address template */
    public function external(): array
    {
        return $this->external;
    }

    /**
     * The bang in $query and the query without it, or null when there is none.
     * The bang is the first or the last word; the first wins.
     *
     * @return array{name:string, rest:string}|null
     */
    public static function parse(string $query): ?array
    {
        $words = preg_split('/\s+/u', trim($query)) ?: [];
        $words = array_values(array_filter($words, static fn(string $w): bool => $w !== ''));
        if ($words === []) {
            return null;
        }
        foreach ([0, count($words) - 1] as $i) {
            $w = $words[$i];
            if (strlen($w) > 1 && $w[0] === '!') {
                $name = strtolower(substr($w, 1));
                if (preg_match(self::NAME, $name) === 1) {
                    array_splice($words, $i, 1);
                    return ['name' => $name, 'rest' => implode(' ', $words)];
                }
            }
        }
        return null;
    }

    /** Where an external bang sends $rest. */
    public static function target(string $template, string $rest): string
    {
        return str_replace('{q}', rawurlencode($rest), $template);
    }

    /**
     * An http(s) address with {q} in its path or query, and nothing that could
     * end the header it is sent in.
     */
    public static function validTemplate(string $url): bool
    {
        $url = trim($url);
        if ($url === '' || strlen($url) > 500 || preg_match('/[\x00-\x20\x7f]/', $url) === 1 || !str_contains($url, '{q}')) {
            return false;
        }
        $parts = parse_url(str_replace('{q}', 'q', $url));
        return is_array($parts)
            && in_array(strtolower((string) ($parts['scheme'] ?? '')), ['http', 'https'], true)
            && ($parts['host'] ?? '') !== ''
            && !isset($parts['user'])
            && !isset($parts['pass']);
    }

    /**
     * The admin's text, one bang per line ("name address"), as a list.
     * Blank lines and lines starting with # are skipped.
     *
     * @return array{bangs: array<string,string>, bad: list<int>} the bangs, and
     *         the line numbers that are not "name address-with-{q}"
     */
    public static function parseLines(string $text): array
    {
        $bangs = [];
        $bad   = [];
        foreach (preg_split('/\R/u', $text) ?: [] as $i => $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#') {
                continue;
            }
            $parts = preg_split('/\s+/', $line, 2) ?: [];
            $name  = strtolower(ltrim($parts[0], '!'));
            $url   = trim($parts[1] ?? '');
            if (preg_match(self::NAME, $name) !== 1 || !self::validTemplate($url) || count($bangs) >= self::MAX) {
                $bad[] = $i + 1;
                continue;
            }
            $bangs[$name] = $url;
        }
        return ['bangs' => $bangs, 'bad' => $bad];
    }

    /** @param array<string,string> $bangs */
    public static function format(array $bangs): string
    {
        $lines = [];
        foreach ($bangs as $name => $url) {
            $lines[] = $name . ' ' . $url;
        }
        return implode("\n", $lines);
    }
}
