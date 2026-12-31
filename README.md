# hbbk – Website des Humanistischen Bildungs- und Begegnungszentrums Konstanz

Umstellung der bestehenden Website **hbbk-bodensee.org** (handgestrickte
HTML/CSS/PHP-Site, kein CMS, keine Datenbank) auf **Statamic**.

## Kernvorgaben (Andreas, 31.12.2026, bindend)

1. **Design bleibt 1:1 erhalten:** Das bestehende Erscheinungsbild der
   hbbk-Site wird vollständig übernommen. Das gbs-Design (gbsbod/gbslvbw)
   ist ausdrücklich KEINE Vorlage für dieses Projekt.
2. **Events:** Die bisherigen Events-Seiten werden mit gleichem Design zu
   EINER Seite zusammengeführt. Angezeigt werden automatisch nur noch
   zukünftige Termine; abgelaufene Termine verschwinden automatisch, bleiben
   aber über einen Link "Ältere" erreichbar (Archiv-Ansicht, gleiche Optik).
3. **Events buchen:** Wird eine eigene statische Seite, getrennt von den
   Events.

## Struktur

- `alt-site/` – 1:1-Kopie der alten Site (Basis; alleinige Referenz für
  Design und Inhalte)
- `statamic-site/` – neue Statamic-Site (erprobtes Skeleton aus gbslvbw/gbsbod
  als technische Basis, Design und Templates aus alt-site übernommen)
- `tickets/` – Ticketsystem: `backlog/`, `doing/`, `done/`, `feedback/`
  (mit `feedback/erledigt/`)
- `docs/` – Projektdokumentation (Inventuren, Konzepte, Checklisten)

## Workflow

- Tickets im Format `TICKET-NNN-slug.md` mit Aufgabe, Schritten und
  Akzeptanzkriterien. Nummerierung projekt-eigen, fortlaufend.
- "durch" heißt nur: vom CLI-Agenten bearbeitet. Die Abnahme erfolgt separat
  durch Andreas nach manueller Prüfung; erst dann doing → done.
- Rollen: CLI-Agent = Umsetzung im VM-Baum; Vibe = Recherche, Außen-Verifikation,
  Aktenführung; Andreas = Abnahme, Deploys, CP-Inhalte.

## Verwandte Projekte

- `gbsbod` (gbs-bodensee.de, live) und `gbslvbw` (gbs-landesverband-bw.de,
  live): gleiche Plattform (IONOS, Statamic), erprobtes Setup. hbbk ist ein
  eigenständiges Projekt mit eigenen Akten; geteilt werden nur
  Plattform-Lehren, kein Content.
- **Pflicht-Regel:** gbs-bodensee.de verlinkt auf hbbk-bodensee.org/mitglied-werden
  (das echte Mitgliedsformular). Diese URL muss nach der Umstellung erhalten
  bleiben oder per Redirect weiterleiten.
