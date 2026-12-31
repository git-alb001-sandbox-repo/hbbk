<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>hbbk - Mitglied werden</title>
    <?php include __DIR__ . '/inc/head.php';?>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" defer></script>
</head>
<body class="bg-white">
    <?php include __DIR__ . '/inc/header.php';?>

    <?php
    // ---------------------------------------------------------------
    // Mitgliedsantrag GBS-Bodensee e.V.
    // Formular auswerten, formatierte Mail erzeugen und versenden
    // ---------------------------------------------------------------
    $errors = [];
    $sent = false;

    function clean($field) {
        return trim(strip_tags($_POST[$field] ?? ''));
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Pflichtfelder pruefen
        $required = ['vorname', 'nachname', 'strasse', 'plz', 'ort', 'email', 'einwilligung'];
        foreach ($required as $field) {
            if (clean($field) === '') {
                $errors[] = $field;
            }
        }
        if (!empty($_POST['email'] ?? '') && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'email';
        }

        // Cloudflare Turnstile pruefen
        $turnstileOk = false;
        if (!empty($_POST['cf-turnstile-response'])) {
            $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => http_build_query([
                    'secret'   => '0x4AAAAAABdiY5fw0S42ML0m2ZSH3m2_INM',
                    'response' => $_POST['cf-turnstile-response'],
                    'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
                ]),
                CURLOPT_RETURNTRANSFER => true,
            ]);
            $result = json_decode(curl_exec($ch), true);
            $turnstileOk = $result['success'] ?? false;
        }
        if (!$turnstileOk) {
            $errors[] = 'turnstile';
        }

        // Wenn alles ok: Mail zusammenbauen und senden
        if (empty($errors)) {

            $anrede    = clean('anrede');
            $titel     = clean('titel');
            $vorname   = clean('vorname');
            $nachname  = clean('nachname');
            $beruf     = clean('beruf');
            $strasse   = clean('strasse');
            $plz       = clean('plz');
            $ort       = clean('ort');
            $telefon   = clean('telefon');
            $mobil     = clean('mobil');
            $email     = clean('email');
            $mitgliedsart = clean('mitgliedsart');
            $iban      = clean('iban');
            $bemerkung = clean('bemerkung');

            $mailTo  = 'info@hbbk-bodensee.org';          // Empfaenger anpassen
            $subject = "Mitgliedsantrag GBS-Bodensee e.V. - $vorname $nachname";

            $body = "Neuer Mitgliedsantrag über das hbbk-Formular\n"
                  . "================================================\n\n"
                  . "Name:            $anrede $titel $vorname $nachname\n"
                  . "  Beruf:         $beruf\n\n"
                  . "Anschrift:\n"
                  . "  Straße:        $strasse\n"
                  . "  PLZ/Ort:       $plz $ort\n\n"
                  . "Kontakt:\n"
                  . "  Telefon:       $telefon\n"
                  . "  Mobil:         $mobil\n"
                  . "  E-Mail:        $email\n\n"
                  . "Mitgliedsart:    $mitgliedsart\n"
                  . (!empty($iban) ? "SEPA-IBAN:       $iban\n" : '')
                  . "\nBemerkung:\n$bemerkung\n\n"
                  . "Gesendet am: " . date('d.m.Y, H:i') . " Uhr\n";

            // Umlaute sicher transportieren (UTF-8)
            $headers  = "From: hbbk Website <no-reply@hbbk-bodensee.org>\r\n";
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
            $headers .= "Reply-To: $email\r\n";

            // @mail(), damit lokale Testumgebung keinen Fehler wirft
            $sent = @mail($mailTo, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
        }
    }
    ?>

    <main class="flex flex-col items-center mb-36">

        <div class="container mx-auto max-w-4xl px-4 text-center text-xl gbs-petrol">

            <div class="relative flex items-center mt-20 mb-16 max-w-md mx-auto">
                <div class="flex-grow border-t-2 light-green"></div>
                <span class="mx-4 flex-shrink-0 text-2xl font-semibold gbs-petrol">Mitglied werden</span>
                <div class="flex-grow border-t-2 light-green"></div>
            </div>

            <div>
                <img src="img/gbs-bodensee.png" alt="Logo GBS-Bodensee e. V." class="w-1/3 mx-auto block">
            </div>

            <div class="text-justify text-gray-500 mt-10 mb-10">
                Das Humanistische Bildungs- und Begegnungszentrum (hbbk) wird vom Verein <a href="https://gbs-bodensee.de/" target="_blank"><span class="gbs-petrol whitespace-nowrap">GBS-Bodensee e. V.</span></a> getragen.<br>
                <br>
                Wenn Sie Mitglied werden m&ouml;chten, dann f&uuml;llen Sie gerne dieses Formular aus. Wir pr&uuml;fen den Antrag und melden uns!
            </div>

            <div class="text-justify text-gray-500 mb-20 text-sm gbs-petrol">
                <a href="pdf/Satzung GBS-Bodensee 2026-10-21.pdf" target="_blank" alt="Satzung">Satzung GBS-Bodensee 2026-10-21.pdf</a><br>
                <a href="pdf/GBS-Bodensee e. V. - Beitragsordnung 2025-11-13.pdf" target="_blank" alt="Satzung">GBS-Bodensee e. V. - Beitragsordnung 2025-11-13.pdf</a><br>
                <a href="pdf/GBS-Bodensee e. V. - Gebührenordnung 2025-11-19.pdf" target="_blank" alt="Satzung">GBS-Bodensee e. V. - Gebührenordnung 2025-11-19.pdf</a><br>
            </div>
        </div>

        <?php if ($sent): ?>
            <div class="container mx-auto max-w-2xl px-4">
                <div class="bg-white shadow-lg rounded-tl-3xl rounded-br-3xl border-1 border-gray-200 p-8 text-center">
                    <h2 class="text-xl font-semibold gbs-petrol mb-4">Vielen Dank!</h2>
                    <p class="text-gray-600 text-base">
                        Ihr Mitgliedsantrag wurde erfolgreich gesendet. Wir pr&uuml;fen ihn und melden uns in K&uuml;rze bei Ihnen.
                    </p>
                </div>
            </div>
        <?php else: ?>

        <div class="container mx-auto max-w-2xl px-4">
            <div class="bg-white shadow-lg rounded-tl-3xl rounded-br-3xl border-1 border-gray-200 p-6 md:p-10 text-left">

                <?php if (!empty($errors)): ?>
                    <div class="mb-6 p-4 bg-red-50 border border-red-300 rounded text-red-700 text-base">
                        <strong>Bitte pr&uuml;fen Sie Ihre Eingaben:</strong>
                        <ul class="list-disc ms-5 mt-2">
                            <?php if (in_array('vorname', $errors)): ?><li>Vorname fehlt</li><?php endif; ?>
                            <?php if (in_array('nachname', $errors)): ?><li>Nachname fehlt</li><?php endif; ?>
                            <?php if (in_array('strasse', $errors)): ?><li>Stra&szlig;e fehlt</li><?php endif; ?>
                            <?php if (in_array('plz', $errors)): ?><li>PLZ fehlt</li><?php endif; ?>
                            <?php if (in_array('ort', $errors)): ?><li>Ort fehlt</li><?php endif; ?>
                            <?php if (in_array('email', $errors)): ?><li>g&uuml;ltige E-Mail-Adresse fehlt</li><?php endif; ?>
                            <?php if (in_array('einwilligung', $errors)): ?><li>Datenschutzerkl&auml;rung muss best&auml;tigt werden</li><?php endif; ?>
                            <?php if (in_array('turnstile', $errors)): ?><li>Spam-Schutz (Turnstile) nicht bestanden</li><?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="mitglied-werden.php" method="POST" class="space-y-4">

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
                            <input type="text" name="titel" id="titel" value="<?= htmlspecialchars($_POST['titel'] ?? '') ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="vorname" class="block text-sm font-medium gbs-petrol">Vorname *</label>
                            <input type="text" name="vorname" id="vorname" required value="<?= htmlspecialchars($_POST['vorname'] ?? '') ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                        <div>
                            <label for="nachname" class="block text-sm font-medium gbs-petrol">Nachname *</label>
                            <input type="text" name="nachname" id="nachname" required value="<?= htmlspecialchars($_POST['nachname'] ?? '') ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                    </div>
<!--
                    <div>
                        <label for="geburtsdatum" class="block text-sm font-medium gbs-petrol">Geburtsdatum (optional)</label>
                        <input type="date" name="geburtsdatum" id="geburtsdatum" value="<?= htmlspecialchars($_POST['geburtsdatum'] ?? '') ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                    </div>
-->
                    <div>
                        <label for="beruf" class="block text-sm font-medium gbs-petrol">Beruf</label>
                        <input type="beruf" name="beruf" id="beruf" value="<?= htmlspecialchars($_POST['beruf'] ?? '') ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                    </div>

                    <div>
                        <label for="strasse" class="block text-sm font-medium gbs-petrol">Stra&szlig;e und Hausnummer *</label>
                        <input type="text" name="strasse" id="strasse" required value="<?= htmlspecialchars($_POST['strasse'] ?? '') ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div class="col-span-1">
                            <label for="plz" class="block text-sm font-medium gbs-petrol">PLZ *</label>
                            <input type="text" name="plz" id="plz" required value="<?= htmlspecialchars($_POST['plz'] ?? '') ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                        <div class="col-span-2">
                            <label for="ort" class="block text-sm font-medium gbs-petrol">Ort *</label>
                            <input type="text" name="ort" id="ort" required value="<?= htmlspecialchars($_POST['ort'] ?? '') ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="telefon" class="block text-sm font-medium gbs-petrol">Telefon (Festnetz)</label>
                            <input type="tel" name="telefon" id="telefon" value="<?= htmlspecialchars($_POST['telefon'] ?? '') ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                        <div>
                            <label for="mobil" class="block text-sm font-medium gbs-petrol">Mobil</label>
                            <input type="mobil" name="mobil" id="mobil" value="<?= htmlspecialchars($_POST['mobil'] ?? '') ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        </div>
                    </div>

                    <div class="text-justify text-gray-600 text-xs">
                        Bitte mindestens eine Telefonnummer angeben.
                    </div>

                    <div>
                        <div>
                            <label for="email" class="block text-sm font-medium gbs-petrol">E-Mail *</label>
                            <input type="email" name="email" id="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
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
<!--
                    <div>
                        <label for="beitrag" class="block text-sm font-medium gbs-petrol">J&auml;hrlicher Mitgliedsbeitrag (EUR) *</label>
                        <input type="number" name="beitrag" id="beitrag" min="10" step="1" value="<?= htmlspecialchars($_POST['beitrag'] ?? '30') ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        <p class="mt-1 text-xs text-gray-400">Mindestbeitrag 30 &euro; / Jahr (erm&auml;&szlig;igt auf Anfrage). Freie H&ouml;he dar&uuml;ber willkommen.</p>
                    </div>
-->
                    <div>
                        <label for="iban" class="block text-sm font-medium gbs-petrol">IBAN f&uuml;r SEPA-Lastschrift (optional)</label>
                        <input type="text" name="iban" id="iban" value="<?= htmlspecialchars($_POST['iban'] ?? '') ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600">
                        <p class="mt-1 text-xs text-gray-600">Wenn angegeben, ziehen wir den Beitrag j&auml;hrlich per Lastschrift ein. Andernfalls erhalten Sie eine Zahlungsaufforderung.</p>
                    </div>

                    <div>
                        <label for="bemerkung" class="block text-sm font-medium gbs-petrol">Bemerkung (optional)</label>
                        <textarea name="bemerkung" id="bemerkung" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 text-base text-gray-600"><?= htmlspecialchars($_POST['bemerkung'] ?? '') ?></textarea>
                    </div>

                    <div class="flex items-center pt-2">
                        <input type="checkbox" name="einwilligung" id="einwilligung" required value="1" <?= isset($_POST['einwilligung']) ? 'checked' : '' ?> class="h-4 w-4 border-gray-300 rounded">
                        <label for="einwilligung" class="ml-2 block text-sm gbs-petrol">
                            Ich habe die <a href="pdf/datenschutzerklaerung.pdf" target="_blank" rel="noopener"><u>Datenschutzerkl&auml;rung</u></a> gelesen und willige in die Verarbeitung meiner Daten zur Bearbeitung des Antrags ein. *
                        </label>
                    </div>

                    <div class="cf-turnstile" data-sitekey="0x4AAAAAABdiY-shYD4y8rUG" data-theme="light"></div>

                    <div class="flex mt-10">
                        <button type="submit" class="our-buttons">
                            <img src="img/hbbk-arrow.svg" class="mr-1 w-5 h-5">Antrag Absenden
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <?php endif; ?>

    </main>

    <?php include __DIR__ . '/inc/footer.php';?>
    <script src="/js/nav.js"></script>

</body>
</html>