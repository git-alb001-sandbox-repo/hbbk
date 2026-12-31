# TICKET-003 – HBBK-Design und Inhalte aus der Altsite migrieren

- **Status:** backlog
- **Datum:** 2026-12-31
- **Autor:** Vibe (Andreas-Vorgabe); Bearbeitung: CLI-Agent, Abnahme durch Andreas
- **Vorgänger:** TICKET-001 (Altsite/Inventur), TICKET-002 (technische Basis und Events-Logik)

## Auftrag

Die in TICKET-002 geschaffene technische Statamic-Basis wird mit dem
**HBBK-Design und den HBBK-Inhalten aus `alt-site/`** befüllt. Design und
Inhalte aus `gbslvbw` dürfen nicht übernommen werden. `alt-site/` bleibt
unangetastet und ist die alleinige optische/inhaltliche Referenz.

## Umfang

1. **Design 1:1:** Event-Cards, Monats-Blöcke, Aufklapp-Elemente, Buttons,
   Preistabelle und Hinweis-Blöcke aus `alt-site/css/styles.css` und den
   Event-Partials in Statamic-Templates/Assets übernehmen. Die alte Tab-Leiste
   entfällt; ihre Funktion ersetzen `/events`, `/events-archiv` und
   `/events-buchen`.
2. **84 Events migrieren:** alle 12 Cards aus `inc/future-events.php` und
   alle 72 Cards aus `inc/past-events.php` wortgetreu inklusive Datum/Uhrzeit
   und Inhalten. Die vorhandene Collection/Blueprint aus TICKET-002 verwenden.
   Die Zuordnung aktuell/archiviert erfolgt allein über das Datumsfeld.
3. **Orphan nicht migrieren:** `inc/past-events_ohne_Eventlinks.php` mit ihren
   29 Cards bleibt nur als unveränderte Referenz in `alt-site/` liegen.
4. **Events buchen:** statischen Pages-Entry mit dem Inhalt aus
   `inc/book-events.php` einschließlich aller mailto-Buchungslinks wortgetreu
   befüllen; von `/events` verlinken und von der Events-Collection trennen.
5. **Globale Blöcke erhalten:** Preistabelle (8 € / 5 € / 0 €), YouTube-Hinweis,
   Newsletter, Programm-PDF-Links (erstes/zweites Halbjahr) und sonstige
   Hinweis-Inhalte der Altsite übernehmen.
6. **ICS:** vorhandene Kalenderdateien aus `alt-site/cal/` zuordnen und je
   Event genau dann „In Kalender eintragen“ anbieten, wenn die Altsite eine
   ICS-Datei verlinkt. Das ICS-Feld und die Link-Ausgabe aus TICKET-002 nutzen.
7. **Bildpfade:** dokumentierte Altsite-Fehler in der neuen Site korrigieren
   (`img/STERBEN-1q` → vorhandene PNG-Datei; Logo-Pfade mit `logos/`-Ordner).
   Korrekturen als wiederholbare Regeln im Migrationskonverter hinterlegen,
   nicht nur in einzelnen Ergebnisdateien. `alt-site/` nicht verändern.
8. **Verifikation:** vorhandene technische Tests weiter grün halten;
   Vollständigkeit der 84 Events und Buchungslinks prüfen; gerenderte
   Screenshots Desktop und mobil sowie den Grenzfall „Termin von heute“ mit
   echten Inhalten wiederholen. `/events` bleibt erreichbar.

## Akzeptanzkriterien

- [ ] HBBK-Design entspricht der Altsite; kein GBS-Design oder GBS-Content
      wurde übernommen.
- [ ] Alle 84 Events sind wortgetreu als Entries migriert; die Orphan-Datei
      wurde nicht migriert.
- [ ] Zukunft/Archiv, Sortierung, Monatsgruppen und „Ältere“-Link funktionieren
      mit echten Inhalten automatisch und im HBBK-Design.
- [ ] „Events buchen“ ist eine separate statische Seite mit vollständigen
      mailto-Links.
- [ ] Preis-, YouTube-, Newsletter- und Programm-PDF-Hinweise sind erhalten.
- [ ] ICS-Links funktionieren genau dort, wo die Altsite Kalenderdateien
      anbietet.
- [ ] Bildpfadkorrekturen sind als Konverter-Regeln dokumentiert und wirksam.
- [ ] Technische Tests sowie Desktop-/Mobil-Screenshots und Heute-Grenzfall
      sind erfolgreich dokumentiert.
