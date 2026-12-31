<?php

namespace App\Http\Controllers;

use App\Mail\FormSubmission;
use App\Services\Turnstile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ContactFormController extends Controller
{
    public function __invoke(Request $request, Turnstile $turnstile): Response|RedirectResponse
    {
        if (! $request->isMethod('POST')) {
            return response('Invalid Request.', 400);
        }

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string'],
            'privacy' => ['accepted'],
            'cf-turnstile-response' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return redirect()->to('/?error=1#a-kontakt');
        }

        $data = $validator->validated();
        if (! $turnstile->verify($data['cf-turnstile-response'], $request->ip())) {
            return redirect()->to('/?error=1#a-kontakt');
        }

        $name = trim(strip_tags($data['name']));
        $email = filter_var($data['email'], FILTER_SANITIZE_EMAIL);
        $message = trim($data['message']);
        $privacy = $request->boolean('privacy') ? 'Ja' : 'Nein';

        $body = "Name: $name\n"
            ."Absender E-Mail Adresse: $email\n"
            ."Datenschutzerklärung bestätigt: $privacy\n\n"
            ."Nachricht:\n$message\n";

        try {
            Mail::to(config('services.hbbk.mail_to'))->send(new FormSubmission(
                subjectLine: 'Neue Nachricht via hbbk-bodensee.org',
                bodyText: $body,
                replyToEmail: $email,
                replyToName: $name,
                fromEmail: config('services.hbbk.contact_from'),
                fromName: 'hbbk Kontaktformular',
            ));
        } catch (Throwable $error) {
            report($error);

            return redirect()->to('/?error=2#a-kontakt');
        }

        return redirect()->to('/?success=1#a-kontakt');
    }
}
