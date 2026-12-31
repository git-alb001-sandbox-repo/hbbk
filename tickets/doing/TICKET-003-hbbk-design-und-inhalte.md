# TICKET-003 – Komplettes HBBK-Design und komplette Inhalte aus der Altsite

- **Status:** doing (Version 2: komplette Site, Andreas-Auftrag 31.12.2026)
- **Datum:** 2026-12-31
- **Autor:** Vibe (Andreas-Vorgaben bindend); Bearbeitung: CLI-Agent,
  Abnahme durch Andreas
- **Vorgänger:** TICKET-001 (alt-site/ + Inventur), TICKET-002
  (technische Basis + Events-Logik)

## Grundregel (bindend, Andreas-Stop 31.12.2026)

Design UND Inhalt kommen AUSSCHLIESSLICH aus `alt-site/`. Kein gbs-Design,
kein gbs-Inhalt, kein gbs-Template, kein gbs-Blueprint, auch nicht aus
gbslvbw. Aus gbslvbw darf nur die bereits in TICKET-002 übernommene
Installationstechnik genutzt werden. `alt-site/` bleibt unangetastet und
ist die alleinige Referenz. EINZIGE bewusste Design-Abweichung: Die
Tab-Leiste der Events-Seite entfällt; ihre Funktion übernehmen /events,
/events-archiv und /events-buchen.

## Umfang

### A. Design-Fundament (gilt für alle Seiten)

1. `css/styles.css` inhaltlich UNVERÄNDERT übernehmen (Einbindungsweg,
   z. B. Vite, ist technische Entscheidung der CLI).
2. Layout 1:1 nachbauen aus `inc/head.php` (head, meta, Favicons,
   manifest.webmanifest), `inc/header.php` (Desktop- UND Mobil-
   Navigation) und `inc/footer.php` als Statamic-Layout/Partials.
3. `js/` (1 Datei) übernehmen (Navigations-/Aufklapp-Funktionen).
   Tab-Logik der Altsite entfällt ersatzlos zugunsten der drei
   Events-Seiten.
4. Favicon-Set übernehmen: favicon.ico, icon.svg, apple-touch-icon.png,
   android-chrome-192x192.png, android-chrome-512x512.png,
   manifest.webmanifest.
5. Assets übernehmen: `img/` komplett (inkl. logos/ und tours/),
   `pdf/` (inkl. Programmflyer), `rsc/`.

### B. Events (Logik steht aus TICKET-002; jetzt Design + echte Inhalte)

1. **84 Events wortgetreu migrieren:** alle 12 Cards aus
   `inc/future-events.php` und alle 72 Cards aus `inc/past-events.php`,
   jeweils mit Datum/Uhrzeit, Titeln, Beschreibungen, Aufklapp-Texten
   (▼ Mehr ...), Eintrittspreisen und Links. Bestehende Collection/
   Blueprint aus TICKET-002 verwenden; Zukunft/Vergangenheit entscheidet
   allein das Datumsfeld.
2. **Event-Card-Design 1:1** aus `alt-site/css/styles.css` und den
   Partials (Monats-Blöcke mit deutschen Monatsnamen, event-title,
   event-description, more-less-btn, Buttons).
3. **Globale Blöcke erhalten** (Preistabelle 8 €/5 €/0 €, YouTube-Hinweis,
   Newsletter-Formular, Programm-PDF-Links Erstes/Zweites Halbjahr) im
   Altsite-Look auf der Events-Hauptseite.
4. **Orphan nicht migrieren:** `inc/past-events_ohne_Eventlinks.php`
   (29 Cards) bleibt nur als Referenz in `alt-site/` liegen.
5. **Events buchen:** statischen Pages-Entry mit dem Inhalt aus
   `inc/book-events.php` befüllen, alle mailto-Buchungslinks wortgetreu;
   gleiche Optik, von /events verlinkt.
6. **ICS:** vorhandene Dateien aus `cal/` den Events zuordnen und je
   Event genau dann "In Kalender eintragen" anbieten, wenn die Altsite
   eine ICS anbietet. ICS-Feld aus TICKET-002 nutzen.
7. **Reservierungs-/Voranmelde-Funktion** (sendMail() aus inc/head.php)
   funktionsfähig übernehmen.

### C. Alle übrigen Seiten (24 weitere Root-Seiten)

1. **Jede Altsite-Seite als Pages-Entry**, Slug = Altsite-URL:
   index, begegnung, beratung, bibliothek, bildung, esoterik, ethik,
   extremismus, kritisches-denken, lebenssinn, okkultismus,
   pseudomedizin, pseudopaedagogik, pseudowissenschaft, religion, sekten,
   spiritualitaet, stellen, team, themen, touren,
   verschwoerungsideologie, werte, mitglied-werden (+ die drei
   Events-Seiten aus B).
   URL-Schema der Altsite (ohne Endung, z. B. /beratung) bleibt erhalten.
2. **Einfachheitsprinzip:** jede Seite = EIN Markdown-Feld, Inhalte
   wortgetreu, inklusive Überschriften, Listen, Links, eingebetteter
   Bilder. Ausnahmen nur, wo technisch nötig (z. B. Startseite mit
   dynamischen Event-Ankerlinks); jede Ausnahme im Vermerk dokumentieren.
3. **themen.php** bleibt Übersichtsseite mit Links auf die 14
   Themenseiten (esoterik bis werte), Struktur und Optik 1:1.
4. **Startseite (index.php):** alle Abschnitte (Angerag/3 Bs, Events und
   Meldungen, hbbk-Begegnungscafé, Leitbild, Kooperationen, Unterstützung,
   Kontakt/Impressum) wortgetreu und im Altsite-Look.
5. **Kontaktformular** der Startseite (Name, E-Mail-Adresse, Nachricht,
   Checkbox "Datenschutzerklärung gelesen"): Felder und Optik 1:1,
   FUNKTION übernehmen: Turnstile-Prüfung plus Mailversand. Umsetzungsweg
   ist technische Entscheidung der CLI (z. B. Statamic-Formular mit
   eigener Turnstile-Verifikation analog contact-form.php). Turnstile-
   Schlüssel gehören in .env, NIEMALS committen. Erfolgsmeldung wie
   Altsite.
6. **PFLICHT: /mitglied-werden** bleibt unter exakt dieser URL erreichbar
   (gbs-bodensee.de verlinkt darauf). Mitgliedswillige dürfen nach der
   Umstellung nichts von der Umstellung merken.
7. **Bildpfad-Korrekturen als Konverter-Regeln** (gbsbod-Lehre: Fixes in
   den Konverter, nicht in Einzeldateien): img/STERBEN-1q → vorhandene
   PNG-Datei; Logo-Referenzen ohne logos/-Unterordner → korrigierte Pfade.
   Dokumentieren, welche Regeln wirken.
8. **Titles:** je Seite den Altsite-<title> übernehmen. BEWUSSTE
   Abweichung zur Abstimmung mit Andreas: index, themen, stellen und
   touren tragen in der Altsite denselben generischen Titel. Vorschlag:
   für diese 4 Seiten singuläre, inhaltsbasierte Titel als dokumentierte
   Normalisierung. Andreas entscheidet; Standard = 1:1 wie Altsite.

### D. Verifikation

1. Gerenderte Screenshots ALLER Seiten Desktop + mobil, Side-by-Side
   gegen die Altsite (alt-site/ bzw. Live-Site).
2. Link-Check: Navigation (Desktop + Mobil), Footer-Links,
   Themen-Übersicht, Event-Anker der Startseite, mailto-Buchungslinks,
   ICS-Links, PDF-Links.
3. Grenzfall "Termin von heute" mit echten Inhalten (Event verschwindet
   rechtzeitig von /events, erscheint im Archiv).
4. Kontaktformular-Testlauf (Turnstile + Test-Mailversand) in der VM.
5. Vollständigkeit: 84 Events, alle 25 Altsite-Seiten, alle Assets
   erreichbar.
6. Feature-Tests aus TICKET-002 bleiben grün.
7. Zwischenstände wie immer sofort committen (max. 30 Minuten);
   Akzeptanzprüfung am Ende gegen DIESES Ticket.

## Akzeptanzkriterien

- [ ] Die komplette Site erscheint im Altsite-Design; kein gbs-Element
      (Design, Inhalt, Template, Blueprint) ist übernommen.
- [ ] Alle 25 Altsite-Seiten sind unter ihren Altsite-URLs erreichbar,
      Inhalte wortgetreu; /mitglied-werden funktioniert unter gleicher
      URL.
- [ ] Alle 84 Events migriert; Zukunft/Archiv/Ältere-Link,
      Monatsblöcke, Aufklapper, Buttons im Altsite-Look und automatisch;
      Orphan nicht migriert.
- [ ] Events buchen: statische Seite mit allen mailto-Links, getrennt
      von der Collection.
- [ ] Preistabelle, YouTube-Hinweis, Newsletter und Programm-PDF-Links
      erhalten.
- [ ] ICS-Links genau dort, wo die Altsite sie anbietet.
- [ ] Kontaktformular und Reservierungs-/Voranmeldefunktion funktionieren
      (Turnstile + Mailversand nachgewiesen); Schlüssel nur in .env.
- [ ] Bildpfad-Fixes wirken als dokumentierte Konverter-Regeln.
- [ ] Screenshots aller Seiten (Desktop + mobil), Link-Check,
      Heute-Grenzfall und TICKET-002-Tests grün dokumentiert.

## Bearbeitungsstand CLI

- Technische Migration und Verifikation sind abgeschlossen; Details und
  Nachweise stehen in `docs/t03-verifikation.md` und
  `docs/t03-screenshots/README.md`.
- Finaler Testlauf: 30 Tests / 1.758 Assertions grün, Pint und npm-Build
  ebenfalls grün. Enthalten sind 27 Pages, 84 Events, die realen
  Heute-Grenzfälle, Formular-/Mail-Tests, Link- und Browser-Checks sowie
  54 Desktop-/Mobil-Screenshot-Vergleiche. Die Testausgabe liegt in
  `docs/t03-phpunit.txt`.
- Review-Fixes: `nav.js` ist jetzt reproduzierbar aus Altsite plus
  versionierter Ergänzung ableitbar; der Event-Querverweis nutzt eindeutig
  `/event/criminal-2`. Alle 16 Buchungsempfänger wurden nach Andreas’
  Freigabe zentral auf `info@hbbk-bodensee.org` korrigiert.
- Andreas hat die technische Mitternachtsregel für das Event mit offener
  Uhrzeit ausdrücklich bestätigt; ein eigener Grenzfalltest sichert sie.
  Zwei Legacy-Slugs mit abweichendem Datumstext bleiben aus
  Kompatibilitätsgründen erhalten und sind ebenfalls getestet.
- `alt-site/` bleibt nachweislich unverändert; `.env` und neue Secrets
  wurden nicht committed. Drei Legacy-Warnungen sind dokumentiert. Den
  vorhandenen Legacy-Turnstile-Secret muss Andreas in Cloudflare rotieren;
  Referenz und Git-Historie bleiben nach seiner Entscheidung unverändert.
- Die unabhängige Review-Nachprüfung ist abgeschlossen: keine
  codebezogenen Blocker mehr. Offen bleiben die externe Secret-Rotation,
  die produktive Mailprüfung und Andreas’ fachliche Abnahme. Status und
  Acceptance-Häkchen bleiben bis zu dieser Abnahme bewusst offen.
