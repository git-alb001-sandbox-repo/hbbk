# TICKET-002 – Events: eine Seite, nur zukünftige Termine, "Ältere"-Archiv

- **Status:** backlog (Vorgaben stehen; Feinheiten nach TICKET-001-Inventur
  und Design-Migration zu verfeinern)
- **Datum:** 2026-12-31
- **Autor:** Vibe (Andreas-Vorgabe 31.12.2026, bindend)
- **Bearbeitung:** CLI-Agent; Abnahme durch Andreas

## Vorgabe (Andreas)

Die bisherigen Events-Seiten der Altsite werden mit GLEICHEM Design zu EINER
Events-Seite zusammengeführt:

1. Angezeigt werden automatisch nur noch ZUKÜNFTIGE Termine.
2. Abgelaufene Termine verschwinden automatisch (kein manueller
   Pflegeaufwand), bleiben aber über einen Link "Ältere" erreichbar
   (Archiv-Ansicht, gleiches Design).
3. Die Seite "Events buchen" wird eine STATISCHE Seite, getrennt von den
   Events.

## Fachlicher Lösungsweg (Statamic)

- Collection `events` mit Datumsfeld (Datum/Uhrzeit der Veranstaltung).
  Monats-Gruppierung ("Januar 2027" usw.) und Darstellung der Altsite
  beibehalten.
- Events-Seite: Filter `future:today`, aufsteigend sortiert. Ein abgelaufener
  Termin verschwindet damit automatisch von der Hauptseite.
- "Ältere"-Link (unten auf der Events-Seite) auf eine Archiv-Ansicht:
  Filter `past:today`, absteigend sortiert, gleiches Design.
- "Events buchen": statischer Pages-Entry, unabhängig von der Collection.

## Schritte (nach Design-Migration)

1. Events-Inventur aus alt-site/: alle Events-Seiten und "Events buchen"
   exakt identifizieren (Dateinamen aus docs/inhalts-inventur.md).
2. Design der Events-Seite(n) 1:1 in das Statamic-Template übernehmen
   (CSS, Monats-Blöcke, Aufklapp-Elemente, Buttons, Preistabelle).
3. Collection + Blueprint anlegen, alle Events als Entries migrieren
   (inkl. Datum, Inhalte wortgetreu).
4. Zukunft-Filterung + "Ältere"-Link + statische "Events buchen"-Seite
   umsetzen.
5. Gerenderte Verifikation (Screenshot-Runde Desktop + mobil; Grenzfall:
  Termin von heute).

## Akzeptanzkriterien

- [ ] Events-Seite zeigt automatisch NUR zukünftige Termine (Design wie
      Altsite).
- [ ] Abgelaufene Termine verschwinden automatisch, ohne CP-Eingriff.
- [ ] "Ältere"-Link führt zu den abgelaufenen Terminen (gleiches Design,
      absteigend sortiert).
- [ ] "Events buchen" ist eine statische Seite, getrennt von den Events.
- [ ] Newsletter-/Programm-PDF-/Preis-Hinweise der Altsite bleiben erhalten.
