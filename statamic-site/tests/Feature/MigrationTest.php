<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Carbon;
use Statamic\Facades\Entry;
use Tests\TestCase;

class MigrationTest extends TestCase
{
    private array $report;

    private string $project;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-12-31 12:00:00', 'Europe/Berlin'));
        $this->project = dirname(__DIR__, 3);
        $this->report = json_decode(
            file_get_contents($this->project.'/docs/t03-migration-report.json'),
            true,
            flags: JSON_THROW_ON_ERROR
        );
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_all_27_pages_are_present_and_routable_with_legacy_titles(): void
    {
        $this->assertCount(27, $this->report['pages']);
        $this->assertSame(27, Entry::query()->where('collection', 'pages')->count());

        foreach ($this->report['pages'] as $slug => $page) {
            $entry = Entry::query()->where('collection', 'pages')->where('slug', $slug)->first();
            $this->assertNotNull($entry, "Page entry missing: $slug");
            $this->assertSame($page['title'], $entry->get('title'), "Title changed: $slug");

            $uri = $slug === 'index' ? '/' : '/'.$slug;
            $response = $this->get($uri)
                ->assertOk()
                ->assertSee('<title>'.$page['title'].'</title>', false)
                ->assertDontSee('<pre><code>', false)
                ->assertDontSee('&amp;leftarrow;', false)
                ->assertDontSee('{{', false);
            $this->assertSame(1, substr_count($response->getContent(), '<footer'), "Duplicate footer: $slug");
            $this->assertSame(1, substr_count($response->getContent(), 'wave-shape'), "Duplicate wave: $slug");
        }

        $this->get('/begegnung')->assertSee('← Zurück zur Übersicht', false);
        $this->get('/index')->assertRedirect('/');
        $this->get('/mitglied-werden')->assertOk()->assertSee('Mitglied werden');
    }

    public function test_legacy_php_page_urls_redirect_to_the_clean_urls(): void
    {
        foreach (array_keys($this->report['pages']) as $slug) {
            if (in_array($slug, ['events-archiv', 'events-buchen'], true)) {
                continue;
            }
            $target = $slug === 'index' ? '/' : '/'.$slug;
            $this->get('/'.$slug.'.php')->assertRedirect($target);
        }
    }

    public function test_exactly_84_events_are_migrated_and_all_detail_routes_work(): void
    {
        $this->assertSame(12, $this->report['events']['future']);
        $this->assertSame(72, $this->report['events']['past']);
        $this->assertSame(84, $this->report['events']['total']);
        $this->assertSame(84, Entry::query()->where('collection', 'events')->count());

        foreach ($this->report['events']['entries'] as $event) {
            $entry = Entry::query()->where('collection', 'events')->where('slug', $event['slug'])->first();
            $this->assertNotNull($entry, 'Event entry missing: '.$event['slug']);
            $this->assertSame(
                $event['date'],
                $entry->date()->copy()->setTimezone('Europe/Berlin')->format('Y-m-d H:i:s'),
                'Date changed: '.$event['slug']
            );
            $this->assertSame($event['ics'], $entry->get('ics'), 'ICS changed: '.$event['slug']);

            $this->get('/event/'.$event['slug'])
                ->assertOk()
                ->assertSee('id="'.$event['anchor'].'"', false)
                ->assertDontSee('{{', false);
        }

        $this->assertSame(7, count(array_filter(
            $this->report['events']['entries'],
            fn (array $event) => $event['ics'] !== null
        )));
    }

    public function test_future_and_archive_listings_contain_the_real_source_cards(): void
    {
        $future = $this->get('/events')->assertOk();
        $past = $this->get('/events-archiv')->assertOk();

        $this->assertSame(12, substr_count($future->getContent(), 'class="event-card'));
        $this->assertSame(72, substr_count($past->getContent(), 'class="event-card'));
        $future->assertSee('8 €')->assertSee('5 €')->assertSee('0 €')
            ->assertSee('Newsletter abonnieren')
            ->assertSee('Programm des zweiten Halbjahres')
            ->assertSee('erstes Halbjahr');
        $past->assertSee('Hier finden Sie eine Übersicht unserer vergangenen Veranstaltungen');
    }

    public function test_real_event_moves_to_archive_immediately_after_its_start_time(): void
    {
        $entry = Entry::query()
            ->where('collection', 'events')
            ->where('slug', 'diskussion-2027-01-07')
            ->first();
        $this->assertNotNull($entry);
        $this->assertSame(
            '2027-01-07 17:00:00',
            $entry->date()->copy()->setTimezone('Europe/Berlin')->format('Y-m-d H:i:s')
        );

        $anchor = 'id="diskussion-2027-01-07"';
        foreach ([
            '2027-01-07 16:59:59' => [true, false],
            '2027-01-07 17:00:00' => [true, false],
            '2027-01-07 17:00:01' => [false, true],
        ] as $now => [$inFuture, $inArchive]) {
            Carbon::setTestNow(Carbon::parse($now, 'Europe/Berlin'));

            $future = $this->get('/events')->assertOk();
            $archive = $this->get('/events-archiv')->assertOk();
            $inFuture
                ? $future->assertSee($anchor, false)
                : $future->assertDontSee($anchor, false);
            $inArchive
                ? $archive->assertSee($anchor, false)
                : $archive->assertDontSee($anchor, false);
        }
    }

    public function test_unknown_event_time_uses_the_approved_midnight_boundary(): void
    {
        $entry = Entry::query()
            ->where('collection', 'events')
            ->where('slug', 'film-2027-03-16')
            ->first();
        $this->assertNotNull($entry);
        $this->assertSame(
            '2027-03-16 00:00:00',
            $entry->date()->copy()->setTimezone('Europe/Berlin')->format('Y-m-d H:i:s')
        );

        $anchor = 'id="film-2027-03-16"';
        foreach ([
            '2027-03-16 00:00:00' => [true, false],
            '2027-03-16 00:00:01' => [false, true],
        ] as $now => [$inFuture, $inArchive]) {
            Carbon::setTestNow(Carbon::parse($now, 'Europe/Berlin'));

            $future = $this->get('/events')->assertOk();
            $archive = $this->get('/events-archiv')->assertOk();
            $inFuture
                ? $future->assertSee($anchor, false)
                : $future->assertDontSee($anchor, false);
            $inArchive
                ? $archive->assertSee($anchor, false)
                : $archive->assertDontSee($anchor, false);
        }
    }

    public function test_homepage_event_anchors_and_tour_image_fixes_resolve(): void
    {
        $this->get('/')->assertOk();
        $events = $this->get('/events')->assertOk();

        foreach (['diskussion-2027-01-07', 'vortrag-2027-01-26', 'vortrag-2027-02-23', 'film-2027-03-16'] as $anchor) {
            $events->assertSee('id="'.$anchor.'"', false);
        }

        $this->get('/touren')
            ->assertOk()
            ->assertSee('/img/tours/202606_Ebenalp/PXL_20260613_125051801-thumb.jpg', false)
            ->assertSee('/img/tours/202605_SkepKon/SK3-UB-0-thumb.jpeg', false)
            ->assertDontSee('PXL_20260613_125051801-thumb.JPG', false)
            ->assertDontSee('SK3-UB-0-thumb.JPG', false);
    }

    public function test_legacy_event_cross_link_uses_an_unambiguous_detail_route(): void
    {
        $this->get('/event/vortrag-2026-10-06')
            ->assertOk()
            ->assertSee('href="/event/criminal-2"', false)
            ->assertDontSee('https://hbbk-bodensee.org/events#criminal', false);

        $this->get('/event/criminal-2')
            ->assertOk()
            ->assertSee('11.11.2025')
            ->assertSee('Kriminalität: Es wird immer schlimmer, oder?');
    }

    public function test_legacy_event_slugs_remain_compatible_when_their_anchor_date_differs(): void
    {
        foreach ([
            'heidenspass-2026-04-09' => '2026-04-03 22:00:00',
            'bilderbuchkino-2026-05-03' => '2026-03-05 16:00:00',
        ] as $slug => $date) {
            $entry = Entry::query()
                ->where('collection', 'events')
                ->where('slug', $slug)
                ->first();
            $this->assertNotNull($entry);
            $this->assertSame(
                $date,
                $entry->date()->copy()->setTimezone('Europe/Berlin')->format('Y-m-d H:i:s')
            );
            $this->get('/event/'.$slug)
                ->assertOk()
                ->assertSee('id="'.$slug.'"', false);
        }
    }

    public function test_javascript_is_reproducible_and_keeps_required_functions(): void
    {
        $legacy = file_get_contents($this->project.'/alt-site/js/nav.js');
        $additions = file_get_contents($this->project.'/statamic-site/scripts/hbbk-nav-additions.js');
        $target = file_get_contents($this->project.'/statamic-site/public/js/nav.js');
        $newline = str_contains($legacy, "\r\n") ? "\r\n" : "\n";
        $additions = str_replace(["\r\n", "\r"], "\n", $additions);
        $additions = str_replace("\n", $newline, $additions);

        $this->assertSame($legacy.$newline.$newline.$additions, $target);
        $this->assertStringContainsString('function sendMail(', $target);
        $this->assertStringContainsString("querySelectorAll('.event-card')", $target);
        $this->assertStringContainsString('Erfolgs-/Fehler-Toasts', $target);
        $this->assertStringNotContainsString('data-tab', $target);
        $this->assertSame(1, $this->report['assets']['js']['files']);
    }

    public function test_booking_page_has_16_mailto_links_and_no_event_cards(): void
    {
        $response = $this->get('/events-buchen')->assertOk();
        $doc = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML($response->getContent());
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $xp = new DOMXPath($doc);

        $this->assertSame(16, $xp->query('//a[starts-with(@href, "mailto:")]')->length);
        $this->assertSame(16, $xp->query('//a[starts-with(@href, "mailto:info@hbbk-bodensee.org?")]')->length);
        $this->assertSame(0, $xp->query('//a[starts-with(@href, "mailto:info@hbbk-bodensee?")]')->length);
        $this->assertSame(0, $xp->query('//*[contains(concat(" ", normalize-space(@class), " "), " event-card ")]')->length);
        $response->assertSee('Bilderbuchkino')->assertSee('Vorträge');
    }

    public function test_all_migrated_assets_are_byte_identical_to_the_reference(): void
    {
        $expected = ['img' => 236, 'pdf' => 9, 'rsc' => 2, 'cal' => 60];
        foreach ($expected as $folder => $expectedCount) {
            $source = $this->project.'/alt-site/'.$folder;
            $target = $this->project.'/statamic-site/public/'.($folder === 'cal' ? 'assets/cal' : $folder);
            $count = 0;
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS)
            );
            foreach ($iterator as $file) {
                if (! $file->isFile() || in_array($file->getFilename(), ['Thumbs.db', '.DS_Store'], true)) {
                    continue;
                }
                $relative = substr($file->getPathname(), strlen($source) + 1);
                $targetFile = $target.'/'.$relative;
                $this->assertFileExists($targetFile, "Asset missing: $folder/$relative");
                $this->assertSame(
                    hash_file('sha256', $file->getPathname()),
                    hash_file('sha256', $targetFile),
                    "Asset changed: $folder/$relative"
                );
                $count++;
            }
            $this->assertSame($expectedCount, $count, "Asset count changed: $folder");
        }

        foreach (['favicon.ico', 'icon.svg', 'apple-touch-icon.png', 'android-chrome-192x192.png', 'android-chrome-512x512.png', 'manifest.webmanifest', 'css/styles.css'] as $file) {
            $this->assertSame(
                hash_file('sha256', $this->project.'/alt-site/'.$file),
                hash_file('sha256', $this->project.'/statamic-site/public/'.$file),
                "Shared asset changed: $file"
            );
        }
    }
}
