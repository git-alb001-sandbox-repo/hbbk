#!/usr/bin/env php
<?php

declare(strict_types=1);

/*
 * Reproducible HBBK migration from the untouched alt-site reference.
 *
 * Usage: php8.3 statamic-site/scripts/migrate-alt-site.php
 *
 * Every PHP source is rendered in a separate process. This is important for
 * book-events.php, where PHP inside HTML comments generates booking links,
 * and for pages which include the shared head.php (function definitions).
 * Existing entries are overwritten deterministically; unrelated files are
 * not deleted. Operating-system thumbnail files are not copied.
 */

$site = dirname(__DIR__);
$project = dirname($site);
$source = $project.'/alt-site';
$reportPath = $project.'/docs/t03-migration-report.json';

$pageSlugs = [
    'index', 'begegnung', 'beratung', 'bibliothek', 'bildung', 'esoterik',
    'ethik', 'extremismus', 'kritisches-denken', 'lebenssinn', 'okkultismus',
    'pseudomedizin', 'pseudopaedagogik', 'pseudowissenschaft', 'religion',
    'sekten', 'spiritualitaet', 'stellen', 'team', 'themen', 'touren',
    'verschwoerungsideologie', 'werte', 'mitglied-werden', 'events',
];

$report = [
    'source' => 'alt-site',
    'pages' => [],
    'events' => ['future' => 0, 'past' => 0, 'total' => 0, 'entries' => []],
    'assets' => [],
    'url_fixes' => [],
    'warnings' => [],
    'errors' => [],
];

/** @return array{html: string, title: string} */
function renderPhp(string $file): array
{
    $command = [
        'php8.3', '-d', 'display_errors=0', '-d', 'log_errors=0', '-r',
        '$_SERVER["REQUEST_METHOD"]="GET"; $_SERVER["REMOTE_ADDR"]="127.0.0.1"; include $argv[1];',
        '--', $file,
    ];
    $process = proc_open($command, [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ], $pipes, dirname($file));

    if (! is_resource($process)) {
        throw new RuntimeException("Could not render $file");
    }

    fclose($pipes[0]);
    $html = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $status = proc_close($process);

    if ($status !== 0 || trim($html) === '') {
        throw new RuntimeException("Rendering failed for $file (status $status): $stderr");
    }

    $title = '';
    if (preg_match('/<title>(.*?)<\/title>/is', $html, $match)) {
        $title = trim(html_entity_decode(strip_tags($match[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    return ['html' => $html, 'title' => $title];
}

function repairLegacyEventHtml(string $html): string
{
    // Narrow source repairs only; all visible text remains untouched.
    $html = preg_replace('/href="(#[^"]+)"">/', 'href="$1">', $html);
    $html = str_replace('</a <span', '</a> <span', $html);
    $html = str_replace('Forsa-Umfrage<a></b>', 'Forsa-Umfrage</a></b>', $html);

    // The Heidenspass teaser contains block paragraphs inside a p element.
    // Use a div for the outer wrapper so DOMDocument keeps the intended DOM.
    if (preg_match('/<p class="pt-2 event-teaser">\s*(<p><b>Karfreitag.*?Sei dabei und tanze für eine pluralistische Gesellschaft!<\/p>)\s*<\/p>/s', $html, $match)) {
        $html = str_replace($match[0], '<div class="pt-2 event-teaser">'.$match[1].'</div>', $html);
    }

    return $html;
}

function document(string $html): DOMDocument
{
    // libxml knows HTML4 entities only. Decode HTML5 named entities to
    // UTF-8 before parsing so e.g. &leftarrow; does not become visible
    // "&amp;leftarrow;". Keep the five markup-sensitive entities intact.
    $html = preg_replace_callback('/&([a-zA-Z][a-zA-Z0-9]+);/', function (array $match): string {
        if (in_array(strtolower($match[1]), ['amp', 'lt', 'gt', 'quot', 'apos'], true)) {
            return $match[0];
        }
        $decoded = html_entity_decode($match[0], ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return $decoded === $match[0] ? $match[0] : $decoded;
    }, $html);

    $doc = new DOMDocument('1.0', 'UTF-8');
    $previous = libxml_use_internal_errors(true);
    $doc->loadHTML(
        '<?xml encoding="UTF-8">'.$html,
        LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET | LIBXML_COMPACT
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    return $doc;
}

function xpath(DOMDocument $doc): DOMXPath
{
    return new DOMXPath($doc);
}

function removeNode(DOMNode $node): void
{
    $node->parentNode?->removeChild($node);
}

function removeComments(DOMDocument $doc): void
{
    $comments = [];
    foreach (xpath($doc)->query('//comment()') as $comment) {
        $comments[] = $comment;
    }
    foreach ($comments as $comment) {
        removeNode($comment);
    }
}

function classHas(DOMElement $element, string $class): bool
{
    return in_array($class, preg_split('/\s+/', trim($element->getAttribute('class'))) ?: [], true);
}

function removeClasses(DOMElement $element, array $classes): void
{
    $remaining = array_values(array_diff(
        preg_split('/\s+/', trim($element->getAttribute('class'))) ?: [],
        $classes
    ));
    if ($remaining) {
        $element->setAttribute('class', implode(' ', $remaining));
    } else {
        $element->removeAttribute('class');
    }
}

function outerHtml(DOMNode $node): string
{
    return $node->ownerDocument->saveHTML($node);
}

function appendFragment(DOMDocument $doc, DOMNode $parent, string $html): void
{
    $fragment = document('<div id="migration-fragment">'.$html.'</div>');
    $container = $fragment->getElementById('migration-fragment');
    if (! $container) {
        throw new RuntimeException('Could not parse HTML fragment.');
    }
    foreach (iterator_to_array($container->childNodes) as $child) {
        $parent->appendChild($doc->importNode($child, true));
    }
}

function insertFragmentBefore(DOMDocument $doc, DOMNode $reference, string $html): void
{
    $fragment = document('<div id="migration-fragment">'.$html.'</div>');
    $container = $fragment->getElementById('migration-fragment');
    if (! $container) {
        throw new RuntimeException('Could not parse HTML fragment.');
    }
    foreach (iterator_to_array($container->childNodes) as $child) {
        $reference->parentNode->insertBefore($doc->importNode($child, true), $reference);
    }
}

function recordFix(array &$report, string $from, string $to): void
{
    $key = $from.' -> '.$to;
    $report['url_fixes'][$key] = ($report['url_fixes'][$key] ?? 0) + 1;
}

function normalizeUrl(string $url, string $source, array &$report): string
{
    $absoluteFixes = [
        // The visible link text identifies the 11.11.2025 lecture. Use its
        // unambiguous detail route instead of the duplicated legacy anchor.
        'https://hbbk-bodensee.org/events#criminal' => '/event/criminal-2',
    ];
    if (isset($absoluteFixes[$url])) {
        $key = $url.' -> '.$absoluteFixes[$url];
        // Event panels pass through normalization several times; report the
        // content correction once rather than once per migration pass.
        if (! isset($report['url_fixes'][$key])) {
            recordFix($report, $url, $absoluteFixes[$url]);
        }

        return $absoluteFixes[$url];
    }

    if ($url === '' || preg_match('/^(?:[a-z][a-z0-9+.-]*:|\/\/|#|\?)/i', $url)) {
        return $url;
    }

    $suffix = '';
    $path = $url;
    if (preg_match('/^([^?#]*)(.*)$/s', $url, $matches)) {
        $path = $matches[1];
        $suffix = $matches[2];
    }

    $clean = ltrim($path, '/');
    $original = $clean;

    $exactFixes = [
        'img/STERBEN-1q' => 'img/STERBEN-1q.png',
        'img/logo-kritisches-denken.webp' => 'img/logos/logo-kritisches-denken.webp',
        'img/LogoKNfD2026.svg' => 'img/logos/LogoKNfD2026.svg',
    ];

    $tourNames = [
        'PXL_20260613_125051801-thumb.JPG' => 'PXL_20260613_125051801-thumb.jpg',
        'PXL_20260613_125051801.JPG' => 'PXL_20260613_125051801.jpg',
        'PXL_20260613_125324974-thumb.JPG' => 'PXL_20260613_125324974-thumb.jpg',
        'PXL_20260613_125324974.JPG' => 'PXL_20260613_125324974.jpg',
        'PXL_20260613_125759885-thumb.JPG' => 'PXL_20260613_125759885-thumb.jpg',
        'PXL_20260613_125759885.JPG' => 'PXL_20260613_125759885.jpg',
        'SK3-UB-0-thumb.JPG' => 'SK3-UB-0-thumb.jpeg',
        'SK3-UB-0.JPG' => 'SK3-UB-0.jpeg',
        'SK4-UB1-thumb.JPG' => 'SK4-UB1-thumb.jpeg',
        'SK4-UB1.JPG' => 'SK4-UB1.jpeg',
        'SK5-UB2-thumb.JPG' => 'SK5-UB2-thumb.jpeg',
        'SK5-UB2.JPG' => 'SK5-UB2.jpeg',
        'SK6-Gruppe-thumb.JPG' => 'SK6-Gruppe-thumb.jpeg',
        'SK6-Gruppe.JPG' => 'SK6-Gruppe.jpeg',
    ];

    if (isset($exactFixes[$clean])) {
        $clean = $exactFixes[$clean];
    }

    $directory = str_contains($clean, '/') ? dirname($clean) : '';
    $basename = basename($clean);
    if (isset($tourNames[$basename])) {
        $clean = ($directory !== '' && $directory !== '.' ? $directory.'/' : '').$tourNames[$basename];
    }

    if ($clean !== $original) {
        recordFix($report, $original, $clean);
    }

    if (preg_match('#^(img|pdf|rsc|css|js)/#', $clean)) {
        $clean = '/'.$clean;
    } elseif (str_starts_with($clean, 'cal/')) {
        $clean = '/assets/'.$clean;
    } elseif (in_array($clean, ['contact-form.php', 'mitglied-werden.php'], true)) {
        $clean = '/'.$clean;
    } elseif (str_starts_with($path, '/')) {
        $clean = '/'.$clean;
    }

    return $clean.$suffix;
}

function normalizeDocument(DOMDocument $doc, string $source, array &$report): void
{
    removeComments($doc);

    foreach (xpath($doc)->query('//*[@src or @href or @poster or @action or @onclick or @srcset]') as $element) {
        foreach (['src', 'href', 'poster', 'action'] as $attribute) {
            if ($element->hasAttribute($attribute)) {
                $element->setAttribute($attribute, normalizeUrl($element->getAttribute($attribute), $source, $report));
            }
        }

        if ($element->hasAttribute('onclick')) {
            $onclick = preg_replace_callback(
                '/(openFullImage\(\s*([\'\"])(.*?)\2\s*\))/s',
                function (array $match) use ($source, &$report): string {
                    return 'openFullImage('.$match[2].normalizeUrl($match[3], $source, $report).$match[2].')';
                },
                $element->getAttribute('onclick')
            );
            $element->setAttribute('onclick', $onclick);
        }

        if ($element->hasAttribute('srcset')) {
            $candidates = preg_split('/,\s*/', $element->getAttribute('srcset')) ?: [];
            $candidates = array_map(function (string $candidate) use ($source, &$report): string {
                $parts = preg_split('/\s+/', trim($candidate), 2);
                $url = normalizeUrl($parts[0], $source, $report);

                return $url.(isset($parts[1]) ? ' '.$parts[1] : '');
            }, $candidates);
            $element->setAttribute('srcset', implode(', ', $candidates));
        }
    }
}

function extractBodyContent(DOMDocument $doc): string
{
    // Malformed legacy lists can pull the shared footer into <main>.
    // Remove shared elements globally, not only as direct body children,
    // so the layout never renders a second header/footer or inline script.
    $shared = iterator_to_array(xpath($doc)->query(
        '//header | //footer | //script | //*[@id="mobile-menu"] | '
        .'//*[contains(concat(" ", normalize-space(@class), " "), " wave-shape ")]'
    ));
    foreach ($shared as $node) {
        removeNode($node);
    }

    $body = $doc->getElementsByTagName('body')->item(0);
    if (! $body) {
        throw new RuntimeException('Rendered page has no body element.');
    }

    $content = '';
    foreach ($body->childNodes as $child) {
        if ($child instanceof DOMElement) {
            $content .= outerHtml($child)."\n";
        }
    }

    return trim($content);
}

function addFormTechnology(DOMDocument $doc): void
{
    foreach (xpath($doc)->query('//form') as $form) {
        $token = $doc->createElement('input');
        $token->setAttribute('type', 'hidden');
        $token->setAttribute('name', '_token');
        $token->setAttribute('value', '{{ csrf_token }}');
        $form->insertBefore($token, $form->firstChild);
    }

    foreach (xpath($doc)->query('//*[contains(concat(" ", normalize-space(@class), " "), " cf-turnstile ")]') as $widget) {
        $widget->setAttribute('data-sitekey', '{{ turnstile_site_key }}');
    }
}

function addMembershipState(DOMDocument $doc): void
{
    $form = xpath($doc)->query('//form[@action="/mitglied-werden.php"]')->item(0);
    if (! $form instanceof DOMElement) {
        throw new RuntimeException('Membership form not found.');
    }

    $errors = <<<'HTML'
{{ get_errors }}
<div class="mb-6 p-4 bg-red-50 border border-red-300 rounded text-red-700 text-base">
    <strong>Bitte prüfen Sie Ihre Eingaben:</strong>
    <ul class="list-disc ms-5 mt-2">
        {{ fields }}
            {{ messages }}
                <li>{{ message }}</li>
            {{ /messages }}
        {{ /fields }}
    </ul>
</div>
{{ /get_errors }}
HTML;
    insertFragmentBefore($doc, $form, $errors);

    foreach (xpath($doc)->query('.//input[@name and @value]', $form) as $input) {
        if ($input->getAttribute('type') === 'hidden' || in_array($input->getAttribute('type'), ['checkbox', 'radio'], true)) {
            continue;
        }
        $input->setAttribute('value', '{{ old:'.$input->getAttribute('name').' }}');
    }
    foreach (xpath($doc)->query('.//textarea[@name]', $form) as $textarea) {
        $textarea->textContent = '{{ old:'.$textarea->getAttribute('name').' }}';
    }
    foreach (xpath($doc)->query('.//input[@type="checkbox"][@name="einwilligung"]', $form) as $checkbox) {
        $checkbox->setAttribute('data-hbbk-checked', 'old:einwilligung');
    }

    $card = $form->parentNode;
    $container = $card->parentNode;
    $success = <<<'HTML'
{{ if membership_success }}
<div class="container mx-auto max-w-2xl px-4">
    <div class="bg-white shadow-lg rounded-tl-3xl rounded-br-3xl border-1 border-gray-200 p-8 text-center">
        <h2 class="text-xl font-semibold gbs-petrol mb-4">Vielen Dank!</h2>
        <p class="text-gray-600 text-base">
            Ihr Mitgliedsantrag wurde erfolgreich gesendet. Wir prüfen ihn und melden uns in Kürze bei Ihnen.
        </p>
    </div>
</div>
{{ /if }}
HTML;
    insertFragmentBefore($doc, $container, $success);
    $container->parentNode->insertBefore($doc->createTextNode('{{ if !membership_success }}'), $container);
    $container->parentNode->insertBefore($doc->createTextNode('{{ /if }}'), $container->nextSibling);
}

function existingId(string $path): ?string
{
    if (! is_file($path)) {
        return null;
    }
    $contents = file_get_contents($path);

    return preg_match('/^id:\s*[\'\"]?([^\'\"\r\n]+)/m', $contents, $match)
        ? trim($match[1])
        : null;
}

function deterministicUuid(string $value): string
{
    $hash = sha1('hbbk-alt-site:'.$value);
    $bytes = hex2bin(substr($hash, 0, 32));
    $bytes[6] = chr((ord($bytes[6]) & 0x0F) | 0x50);
    $bytes[8] = chr((ord($bytes[8]) & 0x3F) | 0x80);
    $hex = bin2hex($bytes);

    return sprintf('%s-%s-%s-%s-%s',
        substr($hex, 0, 8), substr($hex, 8, 4), substr($hex, 12, 4),
        substr($hex, 16, 4), substr($hex, 20, 12)
    );
}

function yamlString(string $value): string
{
    return "'".str_replace("'", "''", $value)."'";
}

function writeEntry(string $path, string $id, string $title, string $template, string $content, array $extra = []): void
{
    $content = str_replace(["\r\n", "\r"], "\n", $content);
    $content = preg_replace('/[ \t]+$/m', '', $content);

    $frontMatter = [
        'id' => $id,
        'blueprint' => $extra['blueprint'] ?? 'page',
        'title' => $title,
    ];
    if (isset($extra['meta_title'])) {
        $frontMatter['meta_title'] = $extra['meta_title'];
    }
    if (isset($extra['date'])) {
        $frontMatter['date'] = $extra['date'];
    }
    if (isset($extra['ics'])) {
        $frontMatter['ics'] = $extra['ics'];
    }
    if (! empty($extra['ics_in_content'])) {
        $frontMatter['ics_in_content'] = true;
    }
    $frontMatter['template'] = $template;

    $yaml = "---\n";
    foreach ($frontMatter as $key => $value) {
        $yaml .= $key.': '.(is_bool($value) ? ($value ? 'true' : 'false') : yamlString((string) $value))."\n";
    }
    $yaml .= "---\n\n".$content."\n";

    if (! is_dir(dirname($path))) {
        mkdir(dirname($path), 0777, true);
    }
    file_put_contents($path, $yaml);
}

function eventsNavigation(DOMDocument $doc, DOMNode $after): void
{
    $nav = <<<'HTML'
<nav aria-label="Events" class="flex flex-wrap justify-center gap-4 mt-12">
    <a href="/events" class="our-buttons">Aktuelle Events</a>
    <a href="/events-archiv" class="our-buttons">Ältere Events</a>
    <a href="/events-buchen" class="our-buttons">Events buchen</a>
</nav>
HTML;
    $fragment = document($nav);
    $node = $fragment->getElementsByTagName('nav')->item(0);
    $after->parentNode->insertBefore($doc->importNode($node, true), $after->nextSibling);
}

function normalizeBookingRecipients(DOMDocument $doc, array &$report): void
{
    foreach (xpath($doc)->query('//a[starts-with(@href, "mailto:")]') as $link) {
        $url = $link->getAttribute('href');
        $fixed = preg_replace(
            '/^mailto:info@hbbk-bodensee(?=\?|$)/i',
            'mailto:info@hbbk-bodensee.org',
            $url,
            1,
            $count
        );
        if ($count) {
            $link->setAttribute('href', $fixed);
            recordFix($report, 'mailto:info@hbbk-bodensee', 'mailto:info@hbbk-bodensee.org');
        }
    }
}

function migrateEventsPage(string $slug, string $source, string $site, array &$report): void
{
    $rendered = renderPhp($source.'/events.php');
    $doc = document(repairLegacyEventHtml($rendered['html']));
    normalizeDocument($doc, $source, $report);
    if ($slug === 'events-buchen') {
        // Andreas explicitly approved this technical recipient correction;
        // all visible booking text and every subject/body remain untouched.
        normalizeBookingRecipients($doc, $report);
    }
    $xp = xpath($doc);

    foreach (iterator_to_array($xp->query('//button[@data-tab]/parent::div')) as $tabBar) {
        removeNode($tabBar);
    }

    $targets = [
        'events' => ['keep' => 'future-events', 'remove' => ['past-events', 'book-events'], 'partial' => 'events-upcoming', 'title' => $rendered['title']],
        'events-archiv' => ['keep' => 'past-events', 'remove' => ['future-events', 'book-events'], 'partial' => 'events-archive', 'title' => 'hbbk - Ältere Events'],
        'events-buchen' => ['keep' => 'book-events', 'remove' => ['future-events', 'past-events'], 'partial' => null, 'title' => 'hbbk - Events buchen'],
    ];
    $target = $targets[$slug];

    foreach ($target['remove'] as $id) {
        $node = $doc->getElementById($id);
        if ($node) {
            removeNode($node);
        }
    }

    $keep = $doc->getElementById($target['keep']);
    if (! $keep) {
        throw new RuntimeException("Event panel {$target['keep']} not found.");
    }
    removeClasses($keep, ['tab-content', 'active']);

    if ($target['partial']) {
        $children = [];
        foreach ($keep->childNodes as $child) {
            if ($child instanceof DOMElement) {
                $children[] = $child;
            }
        }
        $first = array_shift($children);
        foreach ($children as $child) {
            removeNode($child);
        }
        $placeholder = $doc->createTextNode('{{ partial:'.$target['partial'].' }}');
        if ($first) {
            $keep->insertBefore($placeholder, $first->nextSibling);
        } else {
            $keep->appendChild($placeholder);
        }
    }

    eventsNavigation($doc, $keep);
    $content = extractBodyContent($doc);
    $path = $site.'/content/collections/pages/'.$slug.'.md';
    writeEntry($path, existingId($path) ?? deterministicUuid('page:'.$slug), $target['title'], match ($slug) {
        'events' => 'events-index',
        'events-archiv' => 'events-archive',
        'events-buchen' => 'events-booking',
    }, $content);

    $report['pages'][$slug] = ['title' => $target['title'], 'template' => basename($path), 'bytes' => strlen($content)];
}

function slugify(string $value): string
{
    $value = strtr($value, [
        'ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'Ä' => 'Ae', 'Ö' => 'Oe', 'Ü' => 'Ue', 'ß' => 'ss',
    ]);
    $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
    $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $ascii ?: $value), '-'));

    return $slug !== '' ? $slug : 'event';
}

function elementText(?DOMNode $node): string
{
    if (! $node) {
        return '';
    }

    return trim(preg_replace('/\s+/u', ' ', html_entity_decode($node->textContent, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
}

function migrateEventCards(string $type, string $source, string $site, array &$report): void
{
    $file = $source.'/inc/'.($type === 'future' ? 'future-events.php' : 'past-events.php');
    $rendered = renderPhp($file);
    $doc = document(repairLegacyEventHtml($rendered['html']));
    normalizeDocument($doc, $source, $report);
    $xp = xpath($doc);
    $cards = iterator_to_array($xp->query('//div[contains(concat(" ", normalize-space(@class), " "), " event-card ")]'));
    $usedSlugs = [];
    foreach ($report['events']['entries'] as $existingEntry) {
        $usedSlugs[$existingEntry['slug']] = 1;
    }

    foreach ($cards as $index => $card) {
        $number = $index + 1;
        $headingLink = $xp->query('.//h4//a[starts-with(@href, "#")]', $card)->item(0);
        $anchor = $headingLink ? substr($headingLink->getAttribute('href'), 1) : '';

        $anchorNode = null;
        $previous = $card->previousSibling;
        while ($previous && ! $previous instanceof DOMElement) {
            $previous = $previous->previousSibling;
        }
        if ($previous instanceof DOMElement && $previous->getAttribute('id') !== '') {
            $anchorNode = $previous;
            if ($anchor === '') {
                $anchor = $previous->getAttribute('id');
            }
        }

        $header = elementText($xp->query('.//*[contains(concat(" ", normalize-space(@class), " "), " event-header-text-small ")]', $card)->item(0));
        if ($header === '') {
            // Two legacy senior-cafe cards have a malformed closing </a>
            // which makes libxml discard the span but retain its text in h4.
            $header = elementText($card->getElementsByTagName('h4')->item(0));
        }

        if (preg_match('/(\d{2})\.(\d{2})\.(\d{4}).*?(\d{2}):(\d{2})/s', $header, $dateMatch)) {
            $date = sprintf('%s-%s-%s %s:%s:00', $dateMatch[3], $dateMatch[2], $dateMatch[1], $dateMatch[4], $dateMatch[5]);
        } elseif (preg_match('/(\d{2})\.(\d{2})\.(\d{4})/s', $header, $dateMatch)) {
            // "Sterben ohne Gott" explicitly says that its time will be
            // supplied later. Andreas approved retaining midnight as the
            // technical sorting/filtering value; the visible card and its
            // unknown-time notice stay intact and a boundary test locks it.
            $date = sprintf('%s-%s-%s 00:00:00', $dateMatch[3], $dateMatch[2], $dateMatch[1]);
            $report['warnings'][] = "$type card $number ($anchor): no visible time; technical date value set to 00:00.";
        } else {
            $report['errors'][] = "$type card $number: no date/time in header: $header";

            continue;
        }

        $titleNodes = $xp->query('.//*[contains(concat(" ", normalize-space(@class), " "), " event-title ")]', $card);
        // Past #65 has a red cancellation notice followed by the actual title.
        // Keep both in the card, but use the last title node as entry metadata.
        $title = elementText($titleNodes->item($titleNodes->length - 1));
        if ($titleNodes->length > 1) {
            $report['warnings'][] = "$type card $number ($anchor): multiple event-title nodes; last node used as entry title.";
        }
        if ($title === '') {
            $title = elementText($headingLink);
            $report['warnings'][] = "$type card $number ($anchor): event-title missing; heading used as entry title.";
        }
        if ($anchor === '') {
            $anchor = slugify($title.'-'.$date);
            $report['warnings'][] = "$type card $number: anchor missing; generated from title/date.";
        }

        // Keep the legacy anchor as public slug even if its embedded date is
        // wrong. Existing external links must not break; the actual event
        // date above and the dated filename remain authoritative.
        $slug = slugify($anchor);
        if (isset($usedSlugs[$slug])) {
            $usedSlugs[$slug]++;
            $slug .= '-'.$usedSlugs[$slug];
            $report['warnings'][] = "$type card $number: duplicate slug; suffixed to $slug.";
        } else {
            $usedSlugs[$slug] = 1;
        }

        if ($headingLink instanceof DOMElement) {
            // DOMDocument percent-encodes braces in URI attributes. Use a
            // placeholder and replace it after serialization so Antlers can
            // generate the canonical Statamic detail URL.
            $headingLink->setAttribute('href', 'hbbk-event-url-placeholder');
        }

        $ics = null;
        $icsLink = $xp->query('.//a[contains(@href, ".ics")]', $card)->item(0);
        if ($icsLink instanceof DOMElement) {
            $path = parse_url($icsLink->getAttribute('href'), PHP_URL_PATH);
            $filename = rawurldecode(basename((string) $path));
            $ics = 'cal/'.$filename;
            if (! is_file($source.'/cal/'.$filename)) {
                $report['errors'][] = "$type card $number ($anchor): missing ICS file $filename";
            }
            $icsLink->setAttribute('href', 'hbbk-ics-url-placeholder');
        }

        $content = '';
        if ($anchorNode) {
            $content .= outerHtml($anchorNode)."\n";
        } else {
            $content .= '<div id="'.htmlspecialchars($anchor, ENT_QUOTES | ENT_HTML5, 'UTF-8')."\"></div>\n";
        }
        $content .= str_replace(
            ['hbbk-event-url-placeholder', 'hbbk-ics-url-placeholder'],
            ['{{ url }}', '{{ ics:url }}'],
            outerHtml($card)
        );

        $filename = str_replace(':', '', substr($date, 0, 10).'-'.substr($date, 11, 2).substr($date, 14, 2)).'.'.$slug.'.md';
        $path = $site.'/content/collections/events/'.$filename;
        writeEntry($path, deterministicUuid('event:'.$filename), $title, 'event', $content, [
            'blueprint' => 'events',
            'meta_title' => 'hbbk - '.$title,
            'date' => $date,
            'ics' => $ics,
            'ics_in_content' => $ics !== null,
        ]);

        $report['events'][$type]++;
        $report['events']['entries'][] = [
            'source' => $type,
            'anchor' => $anchor,
            'slug' => $slug,
            'title' => $title,
            'date' => $date,
            'ics' => $ics,
            'file' => $filename,
        ];
    }
}

function cleanPreviousEventFiles(string $reportPath, string $site): void
{
    if (! is_file($reportPath)) {
        return;
    }
    $previous = json_decode(file_get_contents($reportPath), true);
    foreach ($previous['events']['entries'] ?? [] as $entry) {
        $filename = $entry['file'] ?? null;
        if (! $filename || basename($filename) !== $filename) {
            continue;
        }
        $path = $site.'/content/collections/events/'.$filename;
        if (is_file($path)) {
            unlink($path);
        }
    }
}

function migrateJavascript(string $source, string $site, array &$report): void
{
    $legacy = file_get_contents($source.'/js/nav.js');
    $additions = file_get_contents(__DIR__.'/hbbk-nav-additions.js');
    if ($legacy === false || $additions === false) {
        throw new RuntimeException('Could not read legacy or additional JavaScript.');
    }

    $newline = str_contains($legacy, "\r\n") ? "\r\n" : "\n";
    $additions = str_replace(["\r\n", "\r"], "\n", $additions);
    $additions = str_replace("\n", $newline, $additions);
    $content = $legacy.$newline.$newline.$additions;
    $target = $site.'/public/js/nav.js';
    if (! is_dir(dirname($target))) {
        mkdir(dirname($target), 0777, true);
    }
    if (file_put_contents($target, $content) === false) {
        throw new RuntimeException("Could not write $target");
    }

    $report['assets']['js'] = [
        'files' => 1,
        'bytes' => strlen($content),
        'skipped_os_files' => 0,
        'legacy_bytes' => strlen($legacy),
        'sha256_legacy' => hash('sha256', $legacy),
        'sha256_target' => hash('sha256', $content),
    ];
}

function copyTree(string $from, string $to, string $name, array &$report): void
{
    $count = 0;
    $bytes = 0;
    $skipped = 0;
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($from, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterator as $file) {
        if (! $file->isFile()) {
            continue;
        }
        if (in_array($file->getFilename(), ['Thumbs.db', '.DS_Store'], true)) {
            $skipped++;

            continue;
        }
        $relative = substr($file->getPathname(), strlen($from) + 1);
        $target = $to.'/'.$relative;
        if (! is_dir(dirname($target))) {
            mkdir(dirname($target), 0777, true);
        }
        copy($file->getPathname(), $target);
        $count++;
        $bytes += $file->getSize();
    }
    $report['assets'][$name] = ['files' => $count, 'bytes' => $bytes, 'skipped_os_files' => $skipped];
}

try {
    if (! is_dir($source)) {
        throw new RuntimeException("Reference not found: $source");
    }

    cleanPreviousEventFiles($reportPath, $site);

    foreach ($pageSlugs as $slug) {
        if ($slug === 'events') {
            foreach (['events', 'events-archiv', 'events-buchen'] as $eventPage) {
                migrateEventsPage($eventPage, $source, $site, $report);
            }

            continue;
        }

        $rendered = renderPhp($source.'/'.$slug.'.php');
        $doc = document($rendered['html']);
        normalizeDocument($doc, $source, $report);
        addFormTechnology($doc);
        if ($slug === 'mitglied-werden') {
            addMembershipState($doc);
        }
        $content = extractBodyContent($doc);
        $content = str_replace(
            'data-hbbk-checked="old:einwilligung"',
            '{{ if old:einwilligung }}checked{{ /if }}',
            $content
        );
        $path = $site.'/content/collections/pages/'.$slug.'.md';
        writeEntry($path, existingId($path) ?? deterministicUuid('page:'.$slug), $rendered['title'], 'default', $content);
        $report['pages'][$slug] = ['title' => $rendered['title'], 'template' => basename($path), 'bytes' => strlen($content)];
    }

    migrateEventCards('future', $source, $site, $report);
    migrateEventCards('past', $source, $site, $report);
    $report['events']['total'] = $report['events']['future'] + $report['events']['past'];

    foreach (['css' => 'css', 'img' => 'img', 'pdf' => 'pdf', 'rsc' => 'rsc'] as $from => $to) {
        copyTree($source.'/'.$from, $site.'/public/'.$to, $from, $report);
    }
    copyTree($source.'/cal', $site.'/public/assets/cal', 'cal', $report);
    migrateJavascript($source, $site, $report);

    foreach (['favicon.ico', 'icon.svg', 'apple-touch-icon.png', 'android-chrome-192x192.png', 'android-chrome-512x512.png', 'manifest.webmanifest'] as $file) {
        copy($source.'/'.$file, $site.'/public/'.$file);
        $report['assets'][$file] = ['files' => 1, 'bytes' => filesize($source.'/'.$file), 'skipped_os_files' => 0];
    }

    $report['assets']['css_sha256_source'] = hash_file('sha256', $source.'/css/styles.css');
    $report['assets']['css_sha256_target'] = hash_file('sha256', $site.'/public/css/styles.css');

    if (count($report['pages']) !== 27) {
        $report['errors'][] = 'Expected 27 pages (25 legacy + 2 additional), got '.count($report['pages']);
    }
    if ($report['events']['future'] !== 12 || $report['events']['past'] !== 72 || $report['events']['total'] !== 84) {
        $report['errors'][] = 'Expected 12 future + 72 past = 84 events.';
    }

    ksort($report['pages']);
    ksort($report['url_fixes']);
    file_put_contents($reportPath, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n");

    echo sprintf("Pages: %d; events: %d (%d future, %d past); URL fixes: %d\n",
        count($report['pages']), $report['events']['total'], $report['events']['future'],
        $report['events']['past'], array_sum($report['url_fixes'])
    );
    foreach ($report['assets'] as $name => $asset) {
        if (is_array($asset)) {
            echo sprintf("Asset %-35s %4d files, %12d bytes, %d skipped\n", $name, $asset['files'], $asset['bytes'], $asset['skipped_os_files']);
        }
    }
    foreach ($report['warnings'] as $warning) {
        echo "WARNING: $warning\n";
    }
    foreach ($report['errors'] as $error) {
        echo "ERROR: $error\n";
    }
    echo "Report: $reportPath\n";
    exit($report['errors'] ? 1 : 0);
} catch (Throwable $error) {
    $report['errors'][] = $error->getMessage();
    file_put_contents($reportPath, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n");
    fwrite(STDERR, $error->getMessage()."\nReport: $reportPath\n");
    exit(1);
}
