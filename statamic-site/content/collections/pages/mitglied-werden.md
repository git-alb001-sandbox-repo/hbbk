---
id: '62422f32-0148-5cae-af16-a2009708a763'
blueprint: 'page'
title: 'hbbk - Mitglied werden'
template: 'default'
---

<main class="flex flex-col items-center mb-36">

        <div class="container mx-auto max-w-4xl px-4 text-center text-xl gbs-petrol">

            <div class="relative flex items-center mt-20 mb-16 max-w-md mx-auto">
                <div class="flex-grow border-t-2 light-green"></div>
                <span class="mx-4 flex-shrink-0 text-2xl font-semibold gbs-petrol">Mitglied werden</span>
                <div class="flex-grow border-t-2 light-green"></div>
            </div>

            <div>
                <img src="/img/gbs-bodensee.png" alt="Logo GBS-Bodensee e. V." class="w-1/3 mx-auto block">
            </div>

            <div class="text-justify text-gray-500 mt-10 mb-10">
                Das Humanistische Bildungs- und Begegnungszentrum (hbbk) wird vom Verein <a href="https://gbs-bodensee.de/" target="_blank"><span class="gbs-petrol whitespace-nowrap">GBS-Bodensee e. V.</span></a> getragen.<br>
                <br>
                Wenn Sie Mitglied werden möchten, dann füllen Sie gerne dieses Formular aus. Wir prüfen den Antrag und melden uns!
            </div>

            <div class="text-justify text-gray-500 mb-20 text-sm gbs-petrol">
                <a href="/pdf/Satzung%20GBS-Bodensee%202026-10-21.pdf" target="_blank" alt="Satzung">Satzung GBS-Bodensee 2026-10-21.pdf</a><br>
                <a href="/pdf/GBS-Bodensee%20e.%20V.%20-%20Beitragsordnung%202025-11-13.pdf" target="_blank" alt="Satzung">GBS-Bodensee e. V. - Beitragsordnung 2025-11-13.pdf</a><br>
                <a href="/pdf/GBS-Bodensee%20e.%20V.%20-%20Geb%C3%BChrenordnung%202025-11-19.pdf" target="_blank" alt="Satzung">GBS-Bodensee e. V. - Gebührenordnung 2025-11-19.pdf</a><br>
            </div>
        </div>


        {{ if membership_success }}
<div class="container mx-auto max-w-2xl px-4">
    <div class="bg-white shadow-lg rounded-tl-3xl rounded-br-3xl border-1 border-gray-200 p-8 text-center">
        <h2 class="text-xl font-semibold gbs-petrol mb-4">Vielen Dank!</h2>
        <p class="text-gray-600 text-base">
            Ihr Mitgliedsantrag wurde erfolgreich gesendet. Wir prüfen ihn und melden uns in Kürze bei Ihnen.
        </p>
    </div>
</div>
{{ /if }}{{ if !membership_success }}<div class="container mx-auto max-w-2xl px-4">
            <div class="bg-white shadow-lg rounded-tl-3xl rounded-br-3xl border-1 border-gray-200 p-6 md:p-10 text-left">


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
{{ /get_errors }}<form action="/mitglied-werden.php" method="POST" class="space-y-4"><input type="hidden" name="_token" value="{{ csrf_token }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="anrede" class="block text-sm font-medium gbs-petrol">Anrede</label>
                            <select name="anrede" id="anrede" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 bg-white text-base text-gray-600">
                                <option value="Frau">Frau</option>
                                <option value="Herr">Herr</option>
                                <option value="Divers">Divers</option>
                            </select>
                        </div>
                        <div>
                            <label for="titel" class="block text-sm font-medium gbs-petrol">Titel (optional)</label>
                            <input type="text" name="titel" id="titel" value="{{ old:titel }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="vorname" class="block text-sm font-medium gbs-petrol">Vorname *</label>
                            <input type="text" name="vorname" id="vorname" required value="{{ old:vorname }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                        <div>
                            <label for="nachname" class="block text-sm font-medium gbs-petrol">Nachname *</label>
                            <input type="text" name="nachname" id="nachname" required value="{{ old:nachname }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                    </div>

                    <div>
                        <label for="beruf" class="block text-sm font-medium gbs-petrol">Beruf</label>
                        <input type="beruf" name="beruf" id="beruf" value="{{ old:beruf }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                    </div>

                    <div>
                        <label for="strasse" class="block text-sm font-medium gbs-petrol">Straße und Hausnummer *</label>
                        <input type="text" name="strasse" id="strasse" required value="{{ old:strasse }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div class="col-span-1">
                            <label for="plz" class="block text-sm font-medium gbs-petrol">PLZ *</label>
                            <input type="text" name="plz" id="plz" required value="{{ old:plz }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                        <div class="col-span-2">
                            <label for="ort" class="block text-sm font-medium gbs-petrol">Ort *</label>
                            <input type="text" name="ort" id="ort" required value="{{ old:ort }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="telefon" class="block text-sm font-medium gbs-petrol">Telefon (Festnetz)</label>
                            <input type="tel" name="telefon" id="telefon" value="{{ old:telefon }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                        <div>
                            <label for="mobil" class="block text-sm font-medium gbs-petrol">Mobil</label>
                            <input type="mobil" name="mobil" id="mobil" value="{{ old:mobil }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                    </div>

                    <div class="text-justify text-gray-600 text-xs">
                        Bitte mindestens eine Telefonnummer angeben.
                    </div>

                    <div>
                        <div>
                            <label for="email" class="block text-sm font-medium gbs-petrol">E-Mail *</label>
                            <input type="email" name="email" id="email" required value="{{ old:email }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium gbs-petrol">Art der Mitgliedschaft und Jahresbeitrag *</label>
                        <div class="mt-2 space-y-2 text-base text-gray-600">
                            <label class="flex items-center"><input type="radio" name="mitgliedsart" value="ermäßigt" class="me-2">ermäßigt (Schüler / Studenten / Azubis), 20 €</label>
                            <label class="flex items-center"><input type="radio" name="mitgliedsart" value="standard" checked class="me-2">Standard, 60 €</label>
                            <label class="flex items-center"><input type="radio" name="mitgliedsart" value="premium" class="me-2">Premium, 90 €</label>
                        </div>
                    </div>
                    <div class="text-justify text-gray-600 text-xs">
                        Für Premiummitglieder entfallen die regelmäßigen Gebühren (Eintrittsgelder).<br>
                        Alle Mitgliedsarten sind stimmberechtigt.
                    </div>

                    <div>
                        <label for="iban" class="block text-sm font-medium gbs-petrol">IBAN für SEPA-Lastschrift (optional)</label>
                        <input type="text" name="iban" id="iban" value="{{ old:iban }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        <p class="mt-1 text-xs text-gray-600">Wenn angegeben, ziehen wir den Beitrag jährlich per Lastschrift ein. Andernfalls erhalten Sie eine Zahlungsaufforderung.</p>
                    </div>

                    <div>
                        <label for="bemerkung" class="block text-sm font-medium gbs-petrol">Bemerkung (optional)</label>
                        <textarea name="bemerkung" id="bemerkung" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">{{ old:bemerkung }}</textarea>
                    </div>

                    <div class="flex items-center pt-2">
                        <input type="checkbox" name="einwilligung" id="einwilligung" required value="1" class="h-4 w-4 border-gray-300 rounded" {{ if old:einwilligung }}checked{{ /if }}>
                        <label for="einwilligung" class="ml-2 block text-sm gbs-petrol">
                            Ich habe die <a href="/pdf/datenschutzerklaerung.pdf" target="_blank" rel="noopener"><u>Datenschutzerklärung</u></a> gelesen und willige in die Verarbeitung meiner Daten zur Bearbeitung des Antrags ein. *
                        </label>
                    </div>

                    <div class="cf-turnstile" data-sitekey="{{ turnstile_site_key }}" data-theme="light"></div>

                    <div class="flex mt-10">
                        <button type="submit" class="our-buttons">
                            <img src="/img/hbbk-arrow.svg" class="mr-1 w-5 h-5">Antrag Absenden
                        </button>
                    </div>

                </form>
            </div>
        </div>{{ /if }}


    </main>
