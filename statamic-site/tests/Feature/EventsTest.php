<?php

namespace Tests\Feature;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Statamic\Facades\Asset;
use Statamic\Facades\AssetContainer;
use Statamic\Facades\Entry;
use Statamic\Fieldtypes\Assets\MimetypesRule;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Yaml\Yaml;
use Tests\TestCase;

class EventsTest extends TestCase
{
    private array $entryIds = [];

    private $asset;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2027-01-15 12:00:00', 'Europe/Berlin'));

        $this->createEvent('phpunit-frueher-heute', 'PHPUnit Früher heute', '2027-01-15 11:59:00');
        $this->createEvent('phpunit-jetzt', 'PHPUnit Jetzt', '2027-01-15 12:00:00');
        $this->createEvent('phpunit-spaeter-heute', 'PHPUnit Später heute', '2027-01-15 12:01:00');
        $this->createEvent('phpunit-morgen', 'PHPUnit Morgen', '2027-01-16 10:00:00');
        $this->createEvent('phpunit-monatsgrenze', 'PHPUnit Monatsgrenze', '2027-02-01 00:30:00');
        $this->createEvent('phpunit-februar', 'PHPUnit Februar', '2027-02-01 10:00:00');
        $this->createEvent('phpunit-dezember', 'PHPUnit Dezember', '2026-12-31 10:00:00');
        $this->createEvent('phpunit-entwurf', 'PHPUnit Entwurf', '2027-01-17 10:00:00', false);
    }

    protected function tearDown(): void
    {
        try {
            foreach ($this->entryIds as $id) {
                if ($entry = Entry::find($id)) {
                    $entry->delete();
                }
            }

            if ($this->asset) {
                $this->asset->delete();
            }
        } finally {
            Carbon::setTestNow();
            parent::tearDown();
        }
    }

    public function test_main_page_shows_only_current_and_future_events_in_ascending_order(): void
    {
        $response = $this->get('/events');

        $response->assertOk();
        $response->assertSeeInOrder([
            'PHPUnit Jetzt',
            'PHPUnit Später heute',
            'PHPUnit Morgen',
            'PHPUnit Monatsgrenze',
            'PHPUnit Februar',
        ]);
        $response->assertDontSee('PHPUnit Früher heute');
        $response->assertDontSee('PHPUnit Dezember');
        $response->assertDontSee('PHPUnit Entwurf');
    }

    public function test_archive_shows_only_past_events_in_descending_order(): void
    {
        $response = $this->get('/events-archiv');

        $response->assertOk();
        $response->assertSeeInOrder([
            'PHPUnit Früher heute',
            'PHPUnit Dezember',
        ]);
        $response->assertDontSee('PHPUnit Jetzt');
        $response->assertDontSee('PHPUnit Später heute');
        $response->assertDontSee('PHPUnit Morgen');
        $response->assertDontSee('PHPUnit Entwurf');
    }

    public function test_today_boundary_assigns_each_event_to_exactly_one_listing(): void
    {
        $main = $this->get('/events');
        $archive = $this->get('/events-archiv');

        $main->assertSee('PHPUnit Jetzt');
        $main->assertSee('PHPUnit Später heute');
        $main->assertDontSee('PHPUnit Früher heute');

        $archive->assertSee('PHPUnit Früher heute');
        $archive->assertDontSee('PHPUnit Jetzt');
        $archive->assertDontSee('PHPUnit Später heute');
    }

    public function test_month_groups_use_german_names_and_date_order(): void
    {
        $this->get('/events')->assertSeeInOrder([
            'Januar 2027',
            'PHPUnit Jetzt',
            'PHPUnit Später heute',
            'PHPUnit Morgen',
            'Februar 2027',
            'PHPUnit Monatsgrenze',
            'PHPUnit Februar',
        ]);

        $this->get('/events-archiv')->assertSeeInOrder([
            'Januar 2027',
            'PHPUnit Früher heute',
            'Dezember 2026',
            'PHPUnit Dezember',
        ]);
    }

    public function test_static_pages_and_navigation_are_separate_from_event_entries(): void
    {
        $main = $this->get('/events');
        $main->assertSee('href="/events-archiv"', false);
        $main->assertSee('href="/events-buchen"', false);

        $this->get('/events-archiv')->assertOk()->assertSee('Ältere Events');
        $this->get('/events-buchen')
            ->assertOk()
            ->assertSee('Events buchen')
            ->assertDontSee('PHPUnit Jetzt');
    }

    public function test_future_and_past_event_detail_routes_are_public(): void
    {
        $this->get('/event/phpunit-spaeter-heute')
            ->assertOk()
            ->assertSee('PHPUnit Später heute')
            ->assertSee('Inhalt PHPUnit Später heute');

        $this->get('/event/phpunit-frueher-heute')
            ->assertOk()
            ->assertSee('PHPUnit Früher heute')
            ->assertSee('Inhalt PHPUnit Früher heute');
    }

    public function test_draft_event_is_neither_listed_nor_routed(): void
    {
        $this->get('/events')->assertDontSee('PHPUnit Entwurf');
        $this->get('/events-archiv')->assertDontSee('PHPUnit Entwurf');
        $this->get('/event/phpunit-entwurf')->assertNotFound();
    }

    public function test_time_dependent_listings_use_berlin_time_without_static_cache(): void
    {
        $this->assertSame('Europe/Berlin', config('app.timezone'));
        $this->assertSame('Europe/Berlin', config('statamic.system.display_timezone'));
        $this->assertNull(config('statamic.static_caching.strategy'));
    }

    public function test_ics_blueprint_validates_calendar_mime_types(): void
    {
        $blueprint = Yaml::parseFile(
            resource_path('blueprints/collections/events/events.yaml')
        );
        $field = collect($blueprint['fields'])->firstWhere('handle', 'ics');
        [$name, $parameters] = explode(':', $field['field']['validate'], 2);

        $this->assertSame('mimetypes', $name);
        $rule = new MimetypesRule(explode(',', $parameters));

        foreach (['text/calendar', 'application/ics', 'text/x-vcalendar'] as $mimeType) {
            $file = \Mockery::mock(UploadedFile::class);
            $file->shouldReceive('getMimeType')->once()->andReturn($mimeType);

            $this->assertTrue($rule->passes('ics', [$file]));
        }

        $file = \Mockery::mock(UploadedFile::class);
        $file->shouldReceive('getMimeType')->once()->andReturn('text/plain');

        $this->assertFalse($rule->passes('ics', [$file]));
    }

    public function test_ics_asset_is_linked_on_listing_and_detail_pages(): void
    {
        Storage::fake('assets', ['url' => '/assets']);

        $container = AssetContainer::find('assets');
        $container->disk()->put(
            'phpunit-event.ics',
            "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nEND:VCALENDAR\r\n"
        );

        $this->asset = Asset::make()
            ->container($container)
            ->path('phpunit-event.ics');
        $this->asset->save();

        $this->createEvent(
            'phpunit-ics',
            'PHPUnit ICS',
            '2027-01-18 10:00:00',
            true,
            ['ics' => 'phpunit-event.ics']
        );

        $this->get('/events')
            ->assertOk()
            ->assertSee('href="/assets/phpunit-event.ics"', false);

        $this->get('/event/phpunit-ics')
            ->assertOk()
            ->assertSee('href="/assets/phpunit-event.ics"', false)
            ->assertSee('In Kalender eintragen');
    }

    private function createEvent(
        string $slug,
        string $title,
        string $date,
        bool $published = true,
        array $additionalData = []
    ): void {
        $existing = Entry::query()
            ->whereIn('collection', ['events'])
            ->where('slug', $slug)
            ->count();
        $this->assertSame(0, $existing, "Fixture-Slug $slug ist bereits vorhanden.");

        $entry = Entry::make()
            ->collection('events')
            ->slug($slug)
            ->data(array_merge([
                'title' => $title,
                'content' => 'Inhalt '.$title,
            ], $additionalData))
            ->date(Carbon::parse($date, 'Europe/Berlin'))
            ->published($published);

        $this->assertTrue($entry->save());
        $this->entryIds[] = $entry->id();
    }
}
