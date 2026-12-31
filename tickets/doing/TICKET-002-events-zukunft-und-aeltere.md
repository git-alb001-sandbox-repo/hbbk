# TICKET-002 – Events: eine Seite, nur zukünftige Termine, "Ältere"-Archiv, "Events buchen" statisch

- **Status:** doing (technische Basis und Events-Logik; HBBK-Design und
  Inhalte werden in TICKET-003 migriert)
- **Datum:** 2026-12-31 (Version 2, Verfeinerung mit Andreas abgestimmt)
- **Autor:** Vibe (Andreas-Vorgaben bindend); Bearbeitung: CLI-Agent, Abnahme durch Andreas

> **Aktueller Arbeitsauftrag (neuere Andreas-Vorgabe):** TICKET-002 umfasst
> die technische Statamic-Basis und die Events-Logik mit Test-Fixtures.
> HBBK-Design und echte Inhalte – einschließlich der 84 Events, Buchungstexte
> und ICS-Zuordnungen – werden in TICKET-003 migriert. Die folgenden
> fachlichen Anforderungen bleiben dafür verbindlich.

## Ausgangslage (aus TICKET-001-Inventur)

Die Altsite hat EINE Events-Seite (events.php, URL /events) mit DREI Tabs:

| Altsite-Bestand | Datei | Umfang |
|---|---|---|
| Tab "Aktuelle Events" | inc/future-events.php | 12 Event-Cards |
| Tab "Vergangene Events" | inc/past-events.php | 72 Event-Cards |
| Tab "Events Buchen" | inc/book-events.php | Bilderbuchkino-Angebote + Vorträge mit mailto-Buchungslinks |

Dazu: cal/ mit 60 ICS-Kalenderdateien ("In Kalender eintragen", je Event
eine Datei), Preistabelle (8 € / 5 € / 0 €), YouTube-Hinweis,
Newsletter-Formular, Programm-PDFs (Erstes/Zweites Halbjahr), Aufklapp-
Elemente (▼ Mehr ... / more-less-btn).

**Nicht migrieren:** inc/past-events_ohne_Eventlinks.php (29 Cards) wird
von der Altsite nicht eingebunden (nicht referenzierte Altfassung). Sie
bleibt nur in alt-site/ als Referenz liegen.

## Vorgaben (Andreas, bindend)

1. **Nur zukünftige Termine:** Die Events-Hauptseite zeigt automatisch nur
   noch zukünftige Termine. Abgelaufene verschwinden automatisch, ohne
   manuellen Pflegeaufwand.
2. **"Ältere"-Link:** Abgelaufene Termine bleiben über einen Link "Ältere"
   erreichbar (Archiv-Ansicht, gleiches Design).
3. **"Events buchen"** wird eine eigene STATISCHE Seite, getrennt von den
   Events.
4. **Design 1:1:** Optik der Event-Cards, Monats-Blöcke, Aufklapp-Elemente,
   Preistabelle und Hinweis-Blöcke bleiben wie in der Altsite. EINZIGE
   bewusste Abweichung: Die Tab-Leiste entfällt, weil ihre Funktion durch
   die getrennten Seiten und den "Ältere"-Link ersetzt wird.

## Umsetzung (Statamic)

- **Eine Collection `events`** mit Datumsfeld (Datum + Uhrzeit). Es werden
  ALLE 84 Events aus BEIDEN Partials migriert (future-events.php UND
  past-events.php). Die Zuordnung Zukunft/Vergangenheit macht afterwards
  allein das Datumsfeld, nicht die Altsite-Partialeinteilung.
- **Events-Hauptseite (/events):** Filter `future:today`, aufsteigend
  sortiert, Monats-Gruppierung wie Altsite. Enthält die globalen Blöcke der
  Altsite (Preistabelle, YouTube-Hinweis, Newsletter, Programm-PDF-Links).
- **Archiv-Seite ("Ältere"):** Filter `past:today`, absteigend sortiert,
  gleiche Card-Optik. Unten auf der Events-Hauptseite ein "Ältere"-Link
  dorthin (URL-Vorschlag: /events/aeltere, CLI entscheidet technisch).
- **"Events buchen":** statischer Pages-Entry, Inhalt wortgetreu aus
  inc/book-events.php inklusive der mailto-Buchungslinks, erreichbar über
  einen Link von der Events-Seite (analog der bisherigen Tab-Erreichbarkeit).
- **ICS:** je Event die Kalenderdatei anbieten wie in der Altsite
  ("In Kalender eintragen"); nur wo in der Altsite eine ICS existiert.
- **Bildpfad-Korrekturen:** Die dokumentierten Altsite-Bugs (img/STERBEN-1q
  ohne Endung; Logo-Pfade ohne logos/-Unterordner) sind in der NEUEN Site
  zu korrigieren. alt-site/ selbst bleibt unangetastet. Korrekturen als
  Regeln in den Konverter (gbsbod-Lehre: Fixes nie nur in Einzeldateien,
  sonst gehen sie bei Re-Konvertierung verloren).
- **URL /events bleibt erhalten** (Nav-Link in inc/header.php zeigt dorthin).

## Schritte (nach Design-Migration; Design-Übernahme ist eigenes Ticket)

1. Optik aus alt-site/css/styles.css und den Event-Partials in das
   Statamic-Template übernehmen (.tab, .event-title, .event-description,
   .more-less-btn, Monats-Blöcke).
2. Collection events + Blueprint anlegen (Einfachheitsprinzip: title,
   Datum, ein Inhalt-Feld, ICS je Event).
3. 84 Entries migrieren: wortgetreue Inhalte, Datum/Uhrzeit je Event aus
   den Altsite-Angaben, Bildpfad-Korrekturen im Konverter.
4. Hauptseite, Archiv-Seite, "Ältere"-Link und statische "Events buchen"-
   Seite umsetzen.
5. ICS-Anbindung je Event.
6. Gerenderte Verifikation mit Screenshots (Desktop + mobil), Grenzfall:
   Termin von heute.

## Akzeptanzkriterien

- [ ] /events zeigt automatisch NUR zukünftige Termine, aufsteigend, in
      Altsite-Optik (Cards, Monats-Blöcke, Aufklapper, Preistabelle,
      PDF-/Newsletter-/YouTube-Hinweise).
- [ ] Abgelaufene Termine verschwinden automatisch, sobald ihr Datum
      vorbei ist (ohne CP-Eingriff); Grenzfall "heute" geprüft und
      dokumentiert.
- [ ] "Ältere"-Link führt zum Archiv aller abgelaufenen Termine,
      absteigend sortiert, gleiches Design.
- [ ] Alle 84 Events als Entries migriert (wortgetreu); Orphan-Datei
      nicht migriert.
- [ ] "Events buchen" ist eine statische Seite mit mailto-Links 1:1,
      getrennt von der Collection, von der Events-Seite verlinkt.
- [ ] ICS-"In Kalender eintragen" funktioniert je Event wie in der
      Altsite (wo ICS vorhanden).
- [ ] Altsite-Bildpfad-Bugs in der neuen Site korrigiert (alt-site/
      unangetastet).
- [ ] URL /events erhalten; gerenderte Verifikation Desktop + mobil.

## Vermerk CLI-Agent – technischer Umfang

- **Basis:** Ausschließlich technische Dateien aus `gbslvbw` HEAD `f51efae`
  übernommen; deren Design, Inhalte, Assets, Users und lokale Konfiguration
  sind nicht enthalten. Basis-Commit: `d94bcf6`.
- **Collection/Blueprint:** `events` mit nativem Datumsfeld inklusive Uhrzeit,
  `Europe/Berlin`, Markdown-Inhalt und optionalem ICS-Asset. vergangene und
  zukünftige Detail-Entries bleiben öffentlich; Drafts bleiben ausgeschlossen.
- **Seiten:** `/events`, `/events-archiv` und `/events-buchen` als statische
  Pages-Entries; Event-Details unter `/event/{slug}`. Die unstrukturierte
  Pages-Collection vermeidet unnötige Tree-/UUID-Abhängigkeiten.
- **Filter:** Eigene Query-Scopes `upcoming_events` (`date >= now`) und
  `past_events` (`date < now`). Dadurch gibt es auch exakt bei `now` keine
  Lücke. Hauptseite aufsteigend, Archiv absteigend; statisches Caching ist
  deaktiviert. Die Scopes vermeiden String-Vergleiche mit dem Antlers-
  Datumsformat.
- **Darstellung:** Der HBBK-eigene Modifier `group_events_by_month` rechnet
  Entry-Daten vor der Gruppierung nach `Europe/Berlin` um und gibt deutsche
  Monatsnamen aus. Templates bleiben semantisch und ohne GBS- oder
  HBBK-Design. ICS-Links erscheinen nur bei vorhandenem Asset; die Blueprint
  validiert Kalender-MIME-Typen statt dateinamensabgeleiteter Extensions.
- **Verifikation:** 10 Feature-Tests mit Fixtures für Zukunft/Vergangenheit,
  Sortierung, Drafts, Detailrouten, statische Seiten, deutsche Monate,
  Zeitzone/cache, Kalender-MIME-Typen und ICS. Abgedeckt sind früher/exakt/
  später am 15.01.2027 sowie der 01.02.2027 um 00:30 Uhr (Berlin).
  Ergebnis: 10 Tests mit 214 Assertions, Pint und Vite-Build erfolgreich.
- **Bewusst offen für TICKET-003:** echte 84 Events und Buchungsinhalte,
  ICS-Zuordnungen, HBBK-Design, globale Hinweisblöcke, Bildpfadkorrekturen
  und Desktop-/Mobil-Screenshots. Die Akzeptanzhäkchen bleiben deshalb
  unverändert offen; `done` erst nach Andreas' Abnahme.
