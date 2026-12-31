<?php

namespace App\Http\Controllers;

use App\Mail\FormSubmission;
use App\Services\Turnstile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Throwable;

class MembershipController extends Controller
{
    public function __invoke(Request $request, Turnstile $turnstile): RedirectResponse
    {
        if (! $request->isMethod('POST')) {
            return redirect()->to('/mitglied-werden', 301);
        }

        $validator = Validator::make($request->all(), [
            'vorname' => ['required', 'string', 'max:255'],
            'nachname' => ['required', 'string', 'max:255'],
            'strasse' => ['required', 'string', 'max:255'],
            'plz' => ['required', 'string', 'max:20'],
            'ort' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'einwilligung' => ['required', 'accepted'],
            'cf-turnstile-response' => ['required', 'string'],
            'anrede' => ['nullable', 'string', 'max:255'],
            'titel' => ['nullable', 'string', 'max:255'],
            'beruf' => ['nullable', 'string', 'max:255'],
            'telefon' => ['nullable', 'string', 'max:255'],
            'mobil' => ['nullable', 'string', 'max:255'],
            'mitgliedsart' => ['nullable', 'string', 'max:255'],
            'iban' => ['nullable', 'string', 'max:255'],
            'bemerkung' => ['nullable', 'string'],
        ], [
            'vorname.required' => 'Vorname fehlt',
            'nachname.required' => 'Nachname fehlt',
            'strasse.required' => 'Straße fehlt',
            'plz.required' => 'PLZ fehlt',
            'ort.required' => 'Ort fehlt',
            'email.required' => 'gültige E-Mail-Adresse fehlt',
            'email.email' => 'gültige E-Mail-Adresse fehlt',
            'einwilligung.required' => 'Datenschutzerklärung muss bestätigt werden',
            'einwilligung.accepted' => 'Datenschutzerklärung muss bestätigt werden',
            'cf-turnstile-response.required' => 'Spam-Schutz (Turnstile) nicht bestanden',
        ]);

        if ($validator->fails()) {
            return $this->formError($validator);
        }

        $data = $validator->validated();
        if (! $turnstile->verify($data['cf-turnstile-response'], $request->ip())) {
            return $this->formError(null, [
                'turnstile' => 'Spam-Schutz (Turnstile) nicht bestanden',
            ]);
        }

        $clean = fn (string $field): string => trim(strip_tags((string) ($data[$field] ?? '')));
        $anrede = $clean('anrede');
        $titel = $clean('titel');
        $vorname = $clean('vorname');
        $nachname = $clean('nachname');
        $beruf = $clean('beruf');
        $strasse = $clean('strasse');
        $plz = $clean('plz');
        $ort = $clean('ort');
        $telefon = $clean('telefon');
        $mobil = $clean('mobil');
        $email = $clean('email');
        $mitgliedsart = $clean('mitgliedsart');
        $iban = $clean('iban');
        $bemerkung = $clean('bemerkung');

        $body = "Neuer Mitgliedsantrag über das hbbk-Formular\n"
            ."================================================\n\n"
            ."Name:            $anrede $titel $vorname $nachname\n"
            ."  Beruf:         $beruf\n\n"
            ."Anschrift:\n"
            ."  Straße:        $strasse\n"
            ."  PLZ/Ort:       $plz $ort\n\n"
            ."Kontakt:\n"
            ."  Telefon:       $telefon\n"
            ."  Mobil:         $mobil\n"
            ."  E-Mail:        $email\n\n"
            ."Mitgliedsart:    $mitgliedsart\n"
            .($iban !== '' ? "SEPA-IBAN:       $iban\n" : '')
            ."\nBemerkung:\n$bemerkung\n\n"
            .'Gesendet am: '.now()->format('d.m.Y, H:i')." Uhr\n";

        try {
            Mail::to(config('services.hbbk.mail_to'))->send(new FormSubmission(
                subjectLine: "Mitgliedsantrag GBS-Bodensee e.V. - $vorname $nachname",
                bodyText: $body,
                replyToEmail: $email,
                replyToName: trim("$vorname $nachname"),
                fromEmail: config('services.hbbk.membership_from'),
                fromName: 'hbbk Website',
            ));
        } catch (Throwable $error) {
            report($error);

            return $this->formError(null, [
                'mail' => 'Beim Senden des Antrags ist ein Fehler aufgetreten. Bitte versuchen Sie es später noch einmal.',
            ]);
        }

        return redirect()->to('/mitglied-werden')->with('membership_success', true);
    }

    private function formError($validator = null, array $messages = []): RedirectResponse
    {
        $redirect = redirect()->to('/mitglied-werden')->withInput();

        if ($validator) {
            return $redirect->withErrors($validator);
        }

        return $redirect->withErrors($messages);
    }
}
