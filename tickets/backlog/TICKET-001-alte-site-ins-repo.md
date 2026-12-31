# TICKET-001 – Alte hbbk-Site als Basis ins Repo übernehmen

- **Status:** backlog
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
