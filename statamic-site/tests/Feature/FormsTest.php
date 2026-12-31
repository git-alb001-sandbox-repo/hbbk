<?php

namespace Tests\Feature;

use App\Mail\FormSubmission;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FormsTest extends TestCase
{
    private const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(VerifyCsrfToken::class);
        config()->set('services.turnstile.secret', 'test-secret');
        config()->set('services.turnstile.site_key', 'test-site-key');
        config()->set('services.hbbk.mail_to', 'info@hbbk-bodensee.org');
        config()->set('services.hbbk.contact_from', 'info@hbbk-bodensee.org');
        config()->set('services.hbbk.membership_from', 'no-reply@hbbk-bodensee.org');
        Mail::fake();
    }

    public function test_contact_endpoint_rejects_non_post_requests(): void
    {
        $this->get('/contact-form.php')
            ->assertStatus(400)
            ->assertSee('Invalid Request.');
        Mail::assertNothingSent();
    }

    public function test_contact_validation_and_turnstile_failures_do_not_send_mail(): void
    {
        $this->post('/contact-form.php', [])->assertRedirect('/?error=1#a-kontakt');
        Mail::assertNothingSent();

        $this->fakeTurnstile(false);
        $this->post('/contact-form.php', $this->contactData())
            ->assertRedirect('/?error=1#a-kontakt');
        Mail::assertNothingSent();
    }

    public function test_contact_form_verifies_turnstile_and_sends_the_expected_mail(): void
    {
        $this->fakeTurnstile(true);
        $this->post('/contact-form.php', $this->contactData())
            ->assertRedirect('/?success=1#a-kontakt');

        Http::assertSent(function (HttpRequest $request): bool {
            parse_str($request->body(), $data);

            return $request->url() === self::VERIFY_URL
                && ($data['secret'] ?? null) === 'test-secret'
                && ($data['response'] ?? null) === 'test-token';
        });
        Mail::assertSent(FormSubmission::class, function (FormSubmission $mail): bool {
            return $mail->hasTo('info@hbbk-bodensee.org')
                && $mail->hasReplyTo('sender@example.org')
                && $mail->subjectLine === 'Neue Nachricht via hbbk-bodensee.org'
                && $mail->fromEmail === 'info@hbbk-bodensee.org'
                && str_contains($mail->bodyText, 'Name: Test Sender')
                && str_contains($mail->bodyText, 'Datenschutzerklärung bestätigt: Ja')
                && str_contains($mail->bodyText, "Nachricht:\nTestnachricht");
        });
    }

    public function test_membership_validation_redisplays_errors_and_old_input(): void
    {
        $this->post('/mitglied-werden.php', [
            'vorname' => 'Max',
            'email' => 'ungueltig',
        ])->assertRedirect('/mitglied-werden');

        $this->get('/mitglied-werden')
            ->assertOk()
            ->assertSee('Nachname fehlt')
            ->assertSee('gültige E-Mail-Adresse fehlt')
            ->assertSee('Spam-Schutz (Turnstile) nicht bestanden')
            ->assertSee('value="Max"', false);
        Mail::assertNothingSent();
    }

    public function test_membership_turnstile_failure_is_visible_and_sends_no_mail(): void
    {
        $this->fakeTurnstile(false);
        $this->post('/mitglied-werden.php', $this->membershipData())
            ->assertRedirect('/mitglied-werden');

        $this->get('/mitglied-werden')
            ->assertOk()
            ->assertSee('Spam-Schutz (Turnstile) nicht bestanden')
            ->assertSee('value="Max"', false);
        Mail::assertNothingSent();
    }

    public function test_membership_form_sends_all_data(): void
    {
        $this->fakeTurnstile(true);
        $this->post('/mitglied-werden.php', $this->membershipData())
            ->assertRedirect('/mitglied-werden')
            ->assertSessionHas('membership_success', true);

        Mail::assertSent(FormSubmission::class, function (FormSubmission $mail): bool {
            return $mail->hasTo('info@hbbk-bodensee.org')
                && $mail->hasReplyTo('max@example.org')
                && $mail->subjectLine === 'Mitgliedsantrag GBS-Bodensee e.V. - Max Mustermann'
                && $mail->fromEmail === 'no-reply@hbbk-bodensee.org'
                && str_contains($mail->bodyText, 'Max Mustermann')
                && str_contains($mail->bodyText, 'Musterstraße 1')
                && str_contains($mail->bodyText, 'DE02120300000000202051')
                && str_contains($mail->bodyText, 'Bemerkung:');
        });
    }

    public function test_membership_success_replaces_the_form(): void
    {
        $this->withSession(['membership_success' => true])->get('/mitglied-werden')
            ->assertOk()
            ->assertSee('Vielen Dank!')
            ->assertSee('Ihr Mitgliedsantrag wurde erfolgreich gesendet.')
            ->assertDontSee('<form action="/mitglied-werden.php"', false);
    }

    public function test_legacy_membership_get_redirects_to_the_clean_url(): void
    {
        $this->get('/mitglied-werden.php')->assertRedirect('/mitglied-werden');
    }

    private function fakeTurnstile(bool $success): void
    {
        Http::fake([
            self::VERIFY_URL => Http::response(['success' => $success]),
        ]);
        Http::preventStrayRequests();
    }

    private function contactData(): array
    {
        return [
            'name' => 'Test Sender',
            'email' => 'sender@example.org',
            'message' => 'Testnachricht',
            'privacy' => '1',
            'cf-turnstile-response' => 'test-token',
        ];
    }

    private function membershipData(): array
    {
        return [
            'anrede' => 'Herr',
            'titel' => 'Dr.',
            'vorname' => 'Max',
            'nachname' => 'Mustermann',
            'beruf' => 'Tester',
            'strasse' => 'Musterstraße 1',
            'plz' => '78464',
            'ort' => 'Konstanz',
            'telefon' => '07531 123456',
            'mobil' => '0170 1234567',
            'email' => 'max@example.org',
            'mitgliedsart' => 'standard',
            'iban' => 'DE02120300000000202051',
            'bemerkung' => 'Testbemerkung',
            'einwilligung' => '1',
            'cf-turnstile-response' => 'test-token',
        ];
    }
}
