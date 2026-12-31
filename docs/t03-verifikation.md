# TICKET-003 – Verifikation

**Ergebnis:** Die technische Umsetzung und die vorgesehenen Prüfungen sind abgeschlossen. Das Ticket bleibt auf **doing**; die fachliche Abnahme durch Andreas ist noch offen. Die Acceptance-Häkchen im Ticket werden deshalb nicht eigenständig gesetzt.

## 1. Referenz und Migrationsumfang

- Alle Design- und Inhaltsdaten stammen aus `alt-site/`; die Installationstechnik aus TICKET-002 bleibt unverändert verwendbar. Es wurde kein GBS-Design, GBS-Template oder GBS-Blueprint aus `gbslvbw` übernommen. Vorkommende GBS-Bodensee-Links, Logos und CSS-Klassennamen sind Bestandteil der HBBK-Altsite.
- `diff -qr /media/sf_hostmount/hbbk-Website /home/andreas/ki-projekte/hbbk/alt-site` endet mit **Exit 0**. Die Referenz umfasst weiterhin **351 Dateien / 197.736.621 Bytes**.
- **27 Pages-Einträge:** 25 ursprüngliche Root-Seiten plus `/events-archiv` und `/events-buchen`; `/mitglied-werden` ist unter der alten URL erreichbar.
- **84 Events:** 12 zukünftige und 72 vergangene Quell-Cards. Die 29 Cards aus `inc/past-events_ohne_Eventlinks.php` wurden nicht migriert.
- Byte-identisch zur Referenz sind **236 Bilddateien, 9 PDFs, 2 rsc-Dateien, 60 ICS-Dateien**, CSS sowie sechs Favicon-/Manifest-Dateien. Eine `Thumbs.db` wurde übersprungen.
- `public/js/nav.js` wird reproduzierbar aus der byte-identischen Legacy-Datei plus `scripts/hbbk-nav-additions.js` erzeugt. Die Ergänzungen enthalten `sendMail()`, Event-Aufklapper und Formular-Toasts; die frühere Tab-Logik entfällt. Ein Regressionstest vergleicht die gesamte erzeugte Datei und die erforderlichen Funktionen.
- `public/css/styles.css` ist byte-identisch; SHA-256 auf beiden Seiten: `b2ec6bc3672758fed6c51f4a2866d73124691b6e1cda8ad1ce74b6d0b2490091`.
- Maschinenlesbarer Migrationsnachweis: [`t03-migration-report.json`](t03-migration-report.json).

## 2. Konverter und bewusste Ausnahmen

Der repeatable Konverter ist `statamic-site/scripts/migrate-alt-site.php`. Er enthält **18 aktive URL-Regeln mit 36 Ersetzungen**:

- 1× `img/STERBEN-1q` → vorhandene PNG-Datei,
- 4× `img/logo-kritisches-denken.webp` → `img/logos/...`,
- 14× Touren-Bildpfade mit korrigierter Groß-/Kleinschreibung und Dateiendung,
- 1× Event-Querverweis `https://hbbk-bodensee.org/events#criminal` → eindeutige Detail-URL `/event/criminal-2`,
- 16× Buchungsempfänger `mailto:info@hbbk-bodensee` → `mailto:info@hbbk-bodensee.org`.

Die Empfänger-Korrektur wurde von Andreas ausdrücklich freigegeben. Alle sichtbaren Buchungstexte sowie Subject und Body bleiben unverändert. Eine zusätzliche Regel für `img/LogoKNfD2026.svg` hat derzeit keine aktive Verwendung, weil das zugehörige verwaiste Partial nicht importiert wird.

Dokumentierte Bestands- und Techniksausnahmen:

- Die generischen Altsite-Titel von `index`, `themen`, `stellen` und `touren` bleiben unverändert.
- `film-2027-03-16` hat keinen sichtbaren Uhrzeit-Text („Uhrzeit wird nachgereicht“). Andreas hat die technische Mitternachtsregel ausdrücklich bestätigt: Intern wird `00:00` für Sortierung/Filter verwendet, der sichtbare Text bleibt unverändert. Ein eigener Test sichert den Wechsel ab `00:00:01`.
- Der doppelte Legacy-Anker `criminal` bleibt in beiden Cards erhalten. Die zweite Detail-URL lautet `criminal-2`; der inhaltlich eindeutige Querverweis auf den Vortrag vom 11.11.2025 zeigt direkt auf diese Detail-URL und ist damit nicht mehr von der doppelten HTML-ID betroffen.
- Legacy-IDs mit abweichendem Datum bleiben als Anker/Slug erhalten, damit bestehende externe Links nicht brechen; das tatsächliche Event-Datum steht im Dateinamen und Datumsfeld. Das betrifft `heidenspass-2026-04-09` (Event 03.04.2026) und `bilderbuchkino-2026-05-03` (Event 05.03.2026). Beide Fälle sind durch Tests abgesichert.
- Nur die **7 in der Altsite aktiv verlinkten ICS-Dateien** werden verlinkt. Alle **60 ICS-Dateien** wurden dennoch byte-identisch migriert; weitere Kalenderlinks wurden nicht ergänzt. Bekannte Legacy-Defekte in ICS-Dateien, einschließlich eines abweichenden `SUMMARY`, wurden nicht still korrigiert.
- `/events-buchen` enthält **16 mailto-Buchungslinks** und keine Event-Cards. Alle verwenden nach Andreas’ Freigabe den versandfähigen Empfänger `info@hbbk-bodensee.org`.
- Die Events-Tab-Leiste entfällt ausschließlich zugunsten der drei ausdrücklich vorgesehenen URLs. Deutsche Monatsblöcke und die datumssortierte Ausgabe stammen aus TICKET-002.

## 3. Automatisierte Tests und Build

Finaler Lauf nach allen Code- und Converter-Änderungen:

- **PHPUnit: 30 Tests, 1.758 Assertions, alle bestanden.** Darin enthalten sind die 10 Tests/214 Assertions aus TICKET-002, 8 Formulartests und 12 Migrationstests. Die vollständige Ausgabe liegt in [`t03-phpunit.txt`](t03-phpunit.txt); der zuvor veraltete lokale PHPUnit-Ergebnis-Cache wurde neu erzeugt und enthält **0 Defekte**.
- **Pint `--test`: 19 Dateien, bestanden.**
- **Vite/npm-Build:** erfolgreich, 3 Module transformiert.
- Reproduktion aus dem Repo-Verzeichnis:

```bash
APP_RUNNING_IN_CONSOLE=true php8.3 /usr/bin/composer --working-dir="$PWD/statamic-site" test
APP_RUNNING_IN_CONSOLE=true php8.3 "$PWD/statamic-site/vendor/bin/pint" --test \
  --config="$PWD/statamic-site/pint.json" \
  "$PWD/statamic-site/app" "$PWD/statamic-site/routes" \
  "$PWD/statamic-site/scripts" "$PWD/statamic-site/tests"
npm --prefix "$PWD/statamic-site" run build
```

### Echte Heute-Grenzfälle

`MigrationTest::test_real_event_moves_to_archive_immediately_after_its_start_time` verwendet das reale Event `diskussion-2027-01-07` mit Start **07.01.2027, 17:00:00 Europe/Berlin** und verändert nur Carbon-Testzeit:

| Testzeit | `/events` | `/events-archiv` |
|---|---|---|
| 16:59:59 | enthalten | nicht enthalten |
| 17:00:00 | enthalten (`date >= now`) | nicht enthalten |
| 17:00:01 | nicht enthalten | enthalten |

`MigrationTest::test_unknown_event_time_uses_the_approved_midnight_boundary` sichert zusätzlich die von Andreas bestätigte Regel für `film-2027-03-16`:

| Testzeit | `/events` | `/events-archiv` |
|---|---|---|
| 16.03.2027 00:00:00 | enthalten | nicht enthalten |
| 16.03.2027 00:00:01 | nicht enthalten | enthalten |

## 4. Formulare und Mailversand

- Kontakt- und Mitgliedschaftsformular validieren serverseitig, prüfen Cloudflare Turnstile und versenden eine Plain-Text-Mail mit den erwarteten Empfängern, Reply-To-, Betreff- und Body-Daten.
- Alte PHP-Endpunkte und die extensionlose Mitgliedschafts-URL bleiben kompatibel. Fehler leiten beziehungsweise rendern mit alten Eingaben zurück; Erfolg zeigt die vorgesehene Bestätigung. Nach erfolgreichem Mitgliedschaftsformular ersetzt die Erfolgs-Karte das Formular.
- `sendMail()` wurde im Browser für Reservierung und Voranmeldung einschließlich Body, Backlink und Bankdaten geprüft.
- **Echter VM-Testlauf:** separater Server auf Port 8901 mit Cloudflares offiziellen Always-pass-Testschlüsseln und Laravel-Log-Mailer; die produktive `.env` blieb unverändert.
  - Kontakt: Turnstile-Token akzeptiert, Redirect zu `/?success=1#a-kontakt`, Testmail im Log nachgewiesen. Beweis: `/tmp/t03-contact-mail.log`, 579 Bytes, SHA-256 `f8333b6fc362d9e5fa589d36edf3b4de2f9627a9de6b8deee9d1c54535666d65`.
  - Mitgliedschaft: Turnstile-Token akzeptiert, sichtbare Meldung „Vielen Dank!“, Formular danach nicht mehr sichtbar, Testmail im Log nachgewiesen. Beweis: `/tmp/t03-membership-mail.log`, 855 Bytes, SHA-256 `2ff911ef4a661292fd0d062e5382933ee48a969417405a66ea37956c8de33ee9`.
- Es wurde **keine produktive Mail versendet**; nachgewiesen ist der echte HTTP-/Formular-/Turnstile-Ablauf mit Log-Transport.
- Die produktive `.env` hat Modus **0600**, ist nachweislich ignoriert und nicht versioniert. `.env.example` enthält nur leere Platzhalter. Der Quelltext-Scan fand keine Turnstile-Schlüssel oder Secret-Zuweisungen.

## 5. Links und Browserfunktionen

Maschinenlesbare Berichte: [`t03-link-check.json`](t03-link-check.json) und [`t03-browser-check.json`](t03-browser-check.json).

- Link-Check per GET über **111 gerenderte Seiten/Details**: **4.262 interne Referenzen, 315 Assets, 1.099 externe Referenzen und 19 mailto-Referenzen**; **keine Fehler**.
- Drei verbleibende Warnungen stammen aus dem Legacy-Bestand:
  1. `/events-archiv`: doppelter Anker `id=criminal` (2×),
  2. `/themen`: doppelte ID `id=title` (14×),
  3. `/bibliothek` verweist auf `#a-oeffnung`, der auch in der Altsite auf `/` fehlt.
- Der Link-Check validiert alle 16 Buchungslinks auf Empfänger `.org` sowie vorhandene Subject-/Body-Parameter. Ein abweichender Empfänger wäre jetzt ein Fehler.
- Browser-Chromium: Desktop- und Mobilnavigation mit jeweils allen 9 Links; Event-Aufklapper öffnen/schließen; Tour-Lightbox öffnen und mit Escape schließen; `sendMail()`-Fälle; mobiler Viewport exakt 390 px mit Menü öffnen/schließen.
- **Desktop-JS-Fehler: 0; Mobil-JS-Fehler: 0.**

## 6. Desktop-/Mobil-Sichtprüfung

- **27 Seiten × 2 Viewports = 54 Full-Page-Vergleiche**, als **61 JPEG-Dateien** abgelegt; lange Event-Seiten wurden in 12.000-px-Abschnitte geteilt.
- **41 Vergleiche sind pixelidentisch.** Sieben gleich große Vergleiche haben lokalisierte, sichtgeprüfte Differences; sechs Event-Vergleiche haben unterschiedliche Höhen und wurden über alle Abschnitte sichtgeprüft.
- Die Differences auf `index` und `touren` entsprechen den dokumentierten Bildpfad-Korrekturen. Auf `beratung`, `lebenssinn` und `stellen` beschränken sie sich auf minimale Text-Rendering-/Antialiasing-Abweichungen; Inhalt und Gesamthöhe stimmen überein.
- Event-Höhendifferenzen entstehen durch Monatsblöcke, Datumssortierung und die getrennte Events-Navigation. Bei langen side-by-side-Archiven verschiebt sich deshalb die zeilenweise Ausrichtung; Karten, Bilder, Texte und Footer wurden trotzdem über sämtliche Abschnitte geprüft.
- Die mobilen Legacy-Overflows bleiben erhalten: `index` 440 px und `touren` 424 px bei beiden Implementierungen, obwohl der CSS-Viewport 390 px beträgt.
- **Desktop- und Mobil-Aufnahmen protokollierten jeweils 0 JavaScript-Fehler.**
- Die Review-Fixes änderten nur nicht sichtbare Linkziele und die reproduzierbare JS-Erzeugung. Der SHA-256 von `public/js/nav.js` blieb beim Konverter-Lauf unverändert; eine sichtbare Neuaufnahme war daher nicht erforderlich.

Alle Bilder, Rohmaße, Pixelwerte und Einordnungen sind in [`t03-screenshots/README.md`](t03-screenshots/README.md) verlinkt; dazu gibt es Desktop- und Mobil-Kontakt sheets sowie die JSON-Rohberichte.

## 7. Review und offene fachliche Abnahme

Das unabhängige Read-only-Review beanstandete zunächst die nicht reproduzierbare JS-Migration, den mehrdeutigen Event-Querverweis, den ungültigen Buchungsempfänger, die Mitternachtsregel, zwei Legacy-Slugs und den tracked Legacy-Secret. JS und Querverweis wurden korrigiert; Andreas hat die Empfänger-Korrektur freigegeben und die Mitternachtsregel ausdrücklich bestätigt. Die Legacy-Slugs bleiben aus Kompatibilitätsgründen erhalten und sind getestet.

Vor einer Produktivschaltung sind die drei verbleibenden Legacy-Warnungen fachlich zu bewerten. Andreas hat entschieden, `alt-site/` und die Git-Historie unverändert zu lassen. Der bereits in zwei Referenzdateien vorhandene Turnstile-Secret muss deshalb **in Cloudflare rotiert** werden; der neue Secret gehört ausschließlich in die lokale `.env`. Das Restrisiko im historischen Referenzbestand bleibt bestehen und sein Wert wird hier nicht reproduziert.

Die produktive Mailzustellung mit den echten Zugangsdaten ist nach der Abnahme in der Zielumgebung zu prüfen. Der hier nachgewiesene VM-Lauf verwendete bewusst den Log-Mailer.

**Unabhängige Review-Nachprüfung der Korrekturen:** abgeschlossen, **keine codebezogenen Blocker mehr**. Der Reviewer bestätigt die 30 Tests/1.758 Assertions, 0 PHPUnit-Cache-Defekte und den Link-Check ohne Fehler. Offen bleiben ausschließlich die externe Secret-Rotation in Cloudflare, die produktive Mailprüfung und die fachliche Abnahme durch Andreas.
