# TICKET-001 – Alte hbbk-Site als Basis ins Repo übernehmen

- **Status:** doing
- **Datum:** 2026-12-31
- **Autor:** Vibe (Andreas-Vorgabe)
- **Bearbeitung:** CLI-Agent; Abnahme durch Andreas

## Aufgabe

Die 1:1-Kopie der alten hbbk-Site (liegt entpackt im sf_hostmount) wird als
`alt-site/` komplett ins Repo übernommen. Sie ist die alleinige Referenz für
Design und Inhalte der Migration.

## Schritte

1. Entpackte Altsite-Kopie aus dem sf_hostmount ins VM-Projektverzeichnis
   (ki-projekte/hbbk/) nach `alt-site/` kopieren. 1:1, nichts umbenennen,
   nichts löschen, nichts "aufräumen".
2. Vollständigkeits-Check: Dateianzahl je Typ bestimmen und im Ticket-Vermerk
   dokumentieren (z. B. 42 PHP, 12 JPG, 3 CSS …). Ordnerstruktur erfassen.
3. Inhalts-Inventur als `docs/inhalts-inventur.md` anlegen: Liste aller
   Seiten mit Dateinamen, insbesondere ALLE Events-Seiten (die Altsite hat
   mehrere davon) und die Seite "Events buchen" exakt benennen.
4. Commit + Push: "TICKET-001: Alte Site als Basis übernommen".
5. Ticket-Vermerk ausfüllen (Entscheidungen, Zahlen). Abnahme erfolgt separat
   durch Andreas; erst danach doing → done.

## Akzeptanzkriterien

- [ ] alt-site/ liegt 1:1 im Repo; Dateianzahl je Typ nachvollziehbar
      dokumentiert (Ticket-Vermerk).
- [ ] docs/inhalts-inventur.md listet alle Seiten inkl. aller Events-Seiten
      und "Events buchen" mit Dateinamen.
- [ ] Commit + Push erfolgt; Repo = VM-Stand.

## Vermerk CLI-Agent

- **Umsetzung:** Altsite von `/media/sf_hostmount/hbbk-Website/` rekursiv mit
  `cp -a` nach `alt-site/` kopiert. Nichts umbenannt, gelöscht oder
  „aufgeräumt“. Der Ticket-Status bleibt bis zur Abnahme auf `doing`.
- **Vollständigkeits-Check:** `diff -qr` zwischen Quelle und Kopie ohne
  Unterschiede. Beide Stände umfassen 351 Dateien und 197.736.621 Bytes in
  14 Verzeichnissen inklusive Wurzel; keine Symlinks.
- **Git-Besonderheit:** `alt-site/pdf/Thumbs.db` wird durch die Regel
  `Thumbs.db` in `.gitignore` erfasst. Weil die Altsite vollständig und 1:1
  versioniert werden soll, wird diese eine Bestandsdatei ausnahmsweise mit
  `git add -f` ausdrücklich getrackt; die allgemeine Ignore-Regel bleibt
  unverändert.
- **Dateien je Extension** (case-insensitiv): 98 JPG, 60 ICS, 53 WEBP,
  52 PNG, 33 PHP, 28 JPEG, 9 PDF, 9 SVG, 2 HTACCESS, 2 ODT, 1 CSS,
  1 DB, 1 ICO, 1 JS, 1 WEBMANIFEST; Summe 351. `.htaccess` und
  `xxx.htaccess` sind in HTACCESS enthalten.
- **Struktur und Inventur:** Ordnerstruktur mit Dateizahlen je Verzeichnis
  sowie alle 25 vollständigen Root-Seiten und der separate Formular-Endpunkt
  sind in `docs/inhalts-inventur.md` dokumentiert.
- **Events exakt identifiziert:** `events.php`,
  `inc/future-events.php` (12 Event-Cards),
  `inc/past-events.php` (72 Event-Cards),
  `inc/book-events.php` und die nicht eingebundene Alternativdatei
  `inc/past-events_ohne_Eventlinks.php` (29 Event-Cards).
- **Events buchen:** Inhalt liegt in `inc/book-events.php` und wird als Tab
  `#book-events` von `events.php` eingebunden; eine eigenständige Root-Seite
  oder separate Buchungs-URL existiert in der Altsite nicht.
- **Entscheidungen:** Die Alternativdatei und alle auffälligen Verweise
  bleiben wegen der 1:1-Vorgabe unangetastet. Generische Title-Duplikate und
  fehlerhafte Bildpfade sind nur in der Inventur dokumentiert, nicht
  korrigiert.
- **Abnahme:** Die Kontrollkästchen und der Statuswechsel `doing` → `done`
  bleiben der gesonderten Prüfung durch Andreas vorbehalten.
