#!/usr/bin/env php
<?php

declare(strict_types=1);

/* Usage: php8.3 statamic-site/scripts/check-links.php [http://127.0.0.1:8899] */

$project = dirname(__DIR__, 2);
$site = dirname(__DIR__);
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8899', '/');
$migration = json_decode(file_get_contents($project.'/docs/t03-migration-report.json'), true, flags: JSON_THROW_ON_ERROR);
$report = [
    'base' => $base,
    'pages' => 0,
    'internal_references' => 0,
    'assets' => 0,
    'external_references' => 0,
    'mailto_references' => 0,
    'warnings' => [],
    'errors' => [],
];
$pages = [];
$references = [];
$external = [];

function fetchUrl(string $url, bool $head = false): array
{
    // Browsers encode spaces and UTF-8 bytes automatically; cURL rejects
    // them in a few legacy onclick attributes unless we normalize first.
    $url = preg_replace_callback('/ |[^\x20-\x7E]/', fn (array $match): string => rawurlencode($match[0]), $url);

    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_NOBODY => $head,
        CURLOPT_USERAGENT => 'HBBK-TICKET-003-Linkcheck/1.0',
    ]);
    $body = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $effective = curl_getinfo($curl, CURLINFO_EFFECTIVE_URL);
    $error = curl_error($curl);
    curl_close($curl);

    return ['status' => $status, 'body' => $body === false ? '' : $body, 'url' => $effective, 'error' => $error];
}

function resolveReference(string $reference, string $current): ?array
{
    $reference = trim(html_entity_decode($reference, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    if ($reference === '' || str_starts_with($reference, 'data:') || str_starts_with($reference, 'javascript:')) {
        return null;
    }
    if (preg_match('/^(mailto:|tel:)/i', $reference)) {
        return ['external' => true, 'scheme' => strtolower(strtok($reference, ':')), 'reference' => $reference];
    }
    if (preg_match('/^https?:\/\//i', $reference) || str_starts_with($reference, '//')) {
        return ['external' => true, 'scheme' => 'http', 'reference' => $reference];
    }

    $currentParts = parse_url($current);
    $root = $currentParts['scheme'].'://'.$currentParts['host'].(isset($currentParts['port']) ? ':'.$currentParts['port'] : '');
    if (str_starts_with($reference, '#')) {
        $path = $currentParts['path'] ?? '/';
        $query = isset($currentParts['query']) ? '?'.$currentParts['query'] : '';

        return ['external' => false, 'url' => $root.$path.$query.$reference, 'fragment' => substr($reference, 1)];
    }

    $fragment = '';
    if (preg_match('/^([^#]*)(#.*)$/s', $reference, $match)) {
        $reference = $match[1];
        $fragment = $match[2];
    }
    $query = '';
    if (preg_match('/^([^?]*)(\?.*)$/s', $reference, $match)) {
        $reference = $match[1];
        $query = $match[2];
    }
    if ($reference === '') {
        $path = $currentParts['path'] ?? '/';
    } elseif (str_starts_with($reference, '/')) {
        $path = $reference;
    } else {
        $currentPath = $currentParts['path'] ?? '/';
        $directory = str_ends_with($currentPath, '/') ? $currentPath : rtrim(dirname($currentPath), '/').'/';
        $path = $directory.$reference;
    }

    $segments = [];
    foreach (explode('/', $path) as $segment) {
        if ($segment === '' || $segment === '.') {
            continue;
        }
        if ($segment === '..') {
            array_pop($segments);
        } else {
            $segments[] = $segment;
        }
    }
    $path = '/'.implode('/', $segments);

    return ['external' => false, 'url' => $root.$path.$query.$fragment, 'fragment' => $fragment ? substr($fragment, 1) : ''];
}

function document(string $html): DOMDocument
{
    $doc = new DOMDocument;
    $previous = libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8">'.$html);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    return $doc;
}

function addReference(array &$references, array &$external, ?array $resolved, string $source): void
{
    if (! $resolved) {
        return;
    }
    if ($resolved['external']) {
        $external[] = ['source' => $source, 'reference' => $resolved['reference'], 'scheme' => $resolved['scheme']];

        return;
    }
    $references[] = ['source' => $source, 'url' => $resolved['url'], 'fragment' => $resolved['fragment']];
}

$pageSlugs = array_keys($migration['pages']);
$urls = [];
foreach ($pageSlugs as $slug) {
    $urls[] = $base.($slug === 'index' ? '/' : '/'.$slug);
}
foreach ($migration['events']['entries'] as $event) {
    $urls[] = $base.'/event/'.$event['slug'];
}

foreach ($urls as $url) {
    $response = fetchUrl($url);
    if ($response['status'] !== 200) {
        $report['errors'][] = "$url returned HTTP {$response['status']} {$response['error']}";

        continue;
    }
    $doc = document($response['body']);
    $xp = new DOMXPath($doc);
    $ids = [];
    foreach ($xp->query('//*[@id]') as $element) {
        $id = $element->getAttribute('id');
        $ids[$id] = ($ids[$id] ?? 0) + 1;
    }
    $pages[$url] = ['ids' => $ids, 'response' => $response];
    $report['pages']++;

    foreach ($xp->query('//*[@src or @href or @poster]') as $element) {
        foreach (['src', 'href', 'poster'] as $attribute) {
            if ($element->hasAttribute($attribute)) {
                if (in_array(strtolower($element->tagName), ['form'], true) && $attribute === 'href') {
                    continue;
                }
                addReference($references, $external, resolveReference($element->getAttribute($attribute), $url), $url);
            }
        }
    }
    foreach ($xp->query('//*[@onclick]') as $element) {
        if (preg_match_all('/openFullImage\(\s*([\'\"])(.*?)\1\s*\)/s', $element->getAttribute('onclick'), $matches)) {
            foreach ($matches[2] as $reference) {
                addReference($references, $external, resolveReference($reference, $url), $url);
            }
        }
    }
    foreach ($xp->query('//*[@srcset]') as $element) {
        foreach (preg_split('/,\s*/', $element->getAttribute('srcset')) ?: [] as $candidate) {
            $parts = preg_split('/\s+/', trim($candidate));
            addReference($references, $external, resolveReference($parts[0], $url), $url);
        }
    }
    foreach ($ids as $id => $count) {
        if ($count > 1) {
            $report['warnings'][] = "$url contains duplicate id=$id ($count times)";
        }
    }
}

$uniqueReferences = [];
foreach ($references as $reference) {
    $uniqueReferences[$reference['url']][] = $reference;
}
$report['internal_references'] = count($references);

foreach ($uniqueReferences as $url => $sources) {
    $parts = parse_url($url);
    $path = $parts['path'] ?? '/';
    $fragment = $parts['fragment'] ?? '';
    $withoutFragment = preg_replace('/#.*$/s', '', $url);

    // Form endpoints are covered by FormsTest, including their non-GET behavior.
    if (in_array($path, ['/contact-form.php', '/mitglied-werden.php'], true)) {
        continue;
    }

    $target = $withoutFragment;
    if (isset($pages[$target])) {
        if ($fragment !== '' && ! isset($pages[$target]['ids'][$fragment])) {
            $message = "$target missing anchor #$fragment referenced from ".$sources[0]['source'];
            if ($fragment === 'a-oeffnung') {
                $report['warnings'][] = $message.' (also missing in the legacy site)';
            } else {
                $report['errors'][] = $message;
            }
        }

        continue;
    }

    $response = fetchUrl($withoutFragment);
    if ($response['status'] >= 400 || $response['status'] === 0) {
        $report['errors'][] = "$withoutFragment returned HTTP {$response['status']} {$response['error']} referenced from ".$sources[0]['source'];
    }
}

foreach ($external as $reference) {
    $report['external_references']++;
    if ($reference['scheme'] === 'mailto') {
        $report['mailto_references']++;
        $mailto = $reference['reference'];
        if (str_contains($reference['source'], '/events-buchen')
            && (! str_contains($mailto, 'subject=') || ! str_contains($mailto, 'body='))) {
            $report['errors'][] = 'Incomplete booking mailto referenced from '.$reference['source'];
        }
        if (str_contains($reference['source'], '/events-buchen')
            && ! str_starts_with($mailto, 'mailto:info@hbbk-bodensee.org?')) {
            $report['errors'][] = 'Unexpected booking recipient referenced from '.$reference['source'];
        }
    }
}

$assetRoots = ['img', 'pdf', 'rsc', 'assets/cal', 'css', 'js'];
foreach ($assetRoots as $folder) {
    $root = $site.'/public/'.$folder;
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if (! $file->isFile()) {
            continue;
        }
        $relative = substr($file->getPathname(), strlen($site.'/public/'));
        if (str_contains($relative, '/.meta/')) {
            continue;
        }
        $encoded = implode('/', array_map('rawurlencode', explode('/', $relative)));
        $url = $base.'/'.$encoded;
        $response = fetchUrl($url);
        if ($response['status'] !== 200) {
            $report['errors'][] = "Asset $url returned HTTP {$response['status']}";
        }
        $report['assets']++;
    }
}
foreach (['favicon.ico', 'icon.svg', 'apple-touch-icon.png', 'android-chrome-192x192.png', 'android-chrome-512x512.png', 'manifest.webmanifest'] as $file) {
    $response = fetchUrl($base.'/'.$file);
    if ($response['status'] !== 200) {
        $report['errors'][] = "Asset $base/$file returned HTTP {$response['status']}";
    }
    $report['assets']++;
}

$report['warnings'] = array_values(array_unique($report['warnings']));
$report['errors'] = array_values(array_unique($report['errors']));
$reportPath = $project.'/docs/t03-link-check.json';
file_put_contents($reportPath, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n");
echo "Pages: {$report['pages']}; internal references: {$report['internal_references']}; assets: {$report['assets']}; external: {$report['external_references']}; mailto: {$report['mailto_references']}\n";
foreach ($report['warnings'] as $warning) {
    echo "WARNING: $warning\n";
}
foreach ($report['errors'] as $error) {
    echo "ERROR: $error\n";
}
echo "Report: $reportPath\n";
exit($report['errors'] ? 1 : 0);
