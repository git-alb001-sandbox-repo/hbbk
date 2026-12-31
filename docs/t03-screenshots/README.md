# TICKET-003 – Screenshot-Vergleiche

Alle 27 Seiten wurden als Full-Page-Vergleich in Desktop (1440 px) und mobil (390 px CSS-Viewport) erfasst. Links steht die unveränderte Altsite, rechts Statamic. Die Bilder sind zur handlichen Betrachtung skaliert; die Maßangaben in der Tabelle beziehen sich auf die unskalierten Browser-Aufnahmen.

- **54 Vergleiche**, **61 JPEG-Dateien**: Lange Event-Seiten wurden in 12.000-px-Abschnitte geteilt.
- **41 Vergleiche sind pixelidentisch** (`changed_pixels = 0`).
- Sieben Vergleiche mit gleicher Bildgröße haben kleine, sichtgeprüfte Abweichungen; sechs Event-Vergleiche haben wegen Monatsblöcken/Navigation unterschiedliche Höhen und wurden daher nicht als Pixelmatrix bewertet.
- Desktop und mobil wurden **keine JavaScript-Fehler** protokolliert.
- Die mobilen Rohbilder von `index` und `touren` sind 440 bzw. 424 px breit, weil die Altsite dort bereits horizontal überläuft; Statamic reproduziert diesen Bestand exakt. Der CSS-Viewport betrug 390 px.
- [`index.json`](index.json) enthält die Rohdaten, [`pixel-comparison.json`](pixel-comparison.json) die Pixelwerte.
- Nur Orientierung, nicht Ersatz für die Einzelbilder: [Desktop-Kontaktsheet](kontakt-desktop.jpg) · [Mobil-Kontaktsheet](kontakt-mobile.jpg).

## Alle Vergleiche

| Seite | Viewport | Altsite roh | Statamic roh | Side-by-side-Bild(er), JPEG-Maße | Pixelprüfung / Sichtprüfung |
|---|---|---:|---:|---|---|
| `index` | desktop | 1440×6407 | 1440×6407 | [index-desktop.jpg](index-desktop.jpg) (1460×3246) | sichtgeprüft; Diff-Anteil 0.0071028 |
| `begegnung` | desktop | 1440×1798 | 1440×1798 | [begegnung-desktop.jpg](begegnung-desktop.jpg) (1460×941) | pixelidentisch |
| `beratung` | desktop | 1440×2362 | 1440×2362 | [beratung-desktop.jpg](beratung-desktop.jpg) (1460×1223) | sichtgeprüft; Diff-Anteil 0.00035369 |
| `bibliothek` | desktop | 1440×1252 | 1440×1252 | [bibliothek-desktop.jpg](bibliothek-desktop.jpg) (1460×668) | pixelidentisch |
| `bildung` | desktop | 1440×2614 | 1440×2614 | [bildung-desktop.jpg](bildung-desktop.jpg) (1460×1349) | pixelidentisch |
| `esoterik` | desktop | 1440×1562 | 1440×1562 | [esoterik-desktop.jpg](esoterik-desktop.jpg) (1460×823) | pixelidentisch |
| `ethik` | desktop | 1440×1551 | 1440×1551 | [ethik-desktop.jpg](ethik-desktop.jpg) (1460×818) | pixelidentisch |
| `extremismus` | desktop | 1440×1525 | 1440×1525 | [extremismus-desktop.jpg](extremismus-desktop.jpg) (1460×804) | pixelidentisch |
| `events` | desktop | 1440×7610 | 1440×7612 | [events-desktop.jpg](events-desktop.jpg) (1460×3848) | sichtgeprüft; Höhe unterschiedlich, daher kein Pixelratio |
| `events-archiv` | desktop | 1440×32558 | 1440×34619 | [events-archiv-desktop.jpg](events-archiv-desktop.jpg) (1460×12042)<br>[events-archiv-desktop-2.jpg](events-archiv-desktop-2.jpg) (1460×5352) | sichtgeprüft; Höhe unterschiedlich, daher kein Pixelratio |
| `events-buchen` | desktop | 1440×2927 | 1440×2977 | [events-buchen-desktop.jpg](events-buchen-desktop.jpg) (1460×1530) | sichtgeprüft; Höhe unterschiedlich, daher kein Pixelratio |
| `kritisches-denken` | desktop | 1440×1462 | 1440×1462 | [kritisches-denken-desktop.jpg](kritisches-denken-desktop.jpg) (1460×773) | pixelidentisch |
| `lebenssinn` | desktop | 1440×1574 | 1440×1574 | [lebenssinn-desktop.jpg](lebenssinn-desktop.jpg) (1460×829) | sichtgeprüft; Diff-Anteil 0.00008824 |
| `mitglied-werden` | desktop | 1440×2333 | 1440×2333 | [mitglied-werden-desktop.jpg](mitglied-werden-desktop.jpg) (1460×1208) | pixelidentisch |
| `okkultismus` | desktop | 1440×1483 | 1440×1483 | [okkultismus-desktop.jpg](okkultismus-desktop.jpg) (1460×784) | pixelidentisch |
| `pseudomedizin` | desktop | 1440×1532 | 1440×1532 | [pseudomedizin-desktop.jpg](pseudomedizin-desktop.jpg) (1460×808) | pixelidentisch |
| `pseudopaedagogik` | desktop | 1440×1636 | 1440×1636 | [pseudopaedagogik-desktop.jpg](pseudopaedagogik-desktop.jpg) (1460×860) | pixelidentisch |
| `pseudowissenschaft` | desktop | 1440×2269 | 1440×2269 | [pseudowissenschaft-desktop.jpg](pseudowissenschaft-desktop.jpg) (1460×1176) | pixelidentisch |
| `religion` | desktop | 1440×1742 | 1440×1742 | [religion-desktop.jpg](religion-desktop.jpg) (1460×913) | pixelidentisch |
| `sekten` | desktop | 1440×1634 | 1440×1634 | [sekten-desktop.jpg](sekten-desktop.jpg) (1460×859) | pixelidentisch |
| `spiritualitaet` | desktop | 1440×1490 | 1440×1490 | [spiritualitaet-desktop.jpg](spiritualitaet-desktop.jpg) (1460×787) | pixelidentisch |
| `stellen` | desktop | 1440×1000 | 1440×1000 | [stellen-desktop.jpg](stellen-desktop.jpg) (1460×542) | sichtgeprüft; Diff-Anteil 0.00030833 |
| `team` | desktop | 1440×5770 | 1440×5770 | [team-desktop.jpg](team-desktop.jpg) (1460×2927) | pixelidentisch |
| `themen` | desktop | 1440×2189 | 1440×2189 | [themen-desktop.jpg](themen-desktop.jpg) (1460×1136) | pixelidentisch |
| `touren` | desktop | 1440×2420 | 1440×2420 | [touren-desktop.jpg](touren-desktop.jpg) (1460×1252) | sichtgeprüft; Diff-Anteil 0.04107352 |
| `verschwoerungsideologie` | desktop | 1440×1602 | 1440×1602 | [verschwoerungsideologie-desktop.jpg](verschwoerungsideologie-desktop.jpg) (1460×843) | pixelidentisch |
| `werte` | desktop | 1440×1462 | 1440×1462 | [werte-desktop.jpg](werte-desktop.jpg) (1460×773) | pixelidentisch |
| `index` | mobile | 440×13330 | 440×13330 | [index-mobile.jpg](index-mobile.jpg) (800×11857) | sichtgeprüft; Diff-Anteil 0.00452926 |
| `begegnung` | mobile | 390×2337 | 390×2337 | [begegnung-mobile.jpg](begegnung-mobile.jpg) (800×2379) | pixelidentisch |
| `beratung` | mobile | 390×3266 | 390×3266 | [beratung-mobile.jpg](beratung-mobile.jpg) (800×3308) | pixelidentisch |
| `bibliothek` | mobile | 390×2180 | 390×2180 | [bibliothek-mobile.jpg](bibliothek-mobile.jpg) (800×2222) | pixelidentisch |
| `bildung` | mobile | 390×3663 | 390×3663 | [bildung-mobile.jpg](bildung-mobile.jpg) (800×3705) | pixelidentisch |
| `esoterik` | mobile | 390×1812 | 390×1812 | [esoterik-mobile.jpg](esoterik-mobile.jpg) (800×1854) | pixelidentisch |
| `ethik` | mobile | 390×1858 | 390×1858 | [ethik-mobile.jpg](ethik-mobile.jpg) (800×1900) | pixelidentisch |
| `extremismus` | mobile | 390×1677 | 390×1677 | [extremismus-mobile.jpg](extremismus-mobile.jpg) (800×1719) | pixelidentisch |
| `events` | mobile | 390×13968 | 390×14006 | [events-mobile.jpg](events-mobile.jpg) (800×12042)<br>[events-mobile-2.jpg](events-mobile-2.jpg) (800×2048) | sichtgeprüft; Höhe unterschiedlich, daher kein Pixelratio |
| `events-archiv` | mobile | 390×65566 | 390×67733 | [events-archiv-mobile.jpg](events-archiv-mobile.jpg) (800×12042)<br>[events-archiv-mobile-2.jpg](events-archiv-mobile-2.jpg) (800×12042)<br>[events-archiv-mobile-3.jpg](events-archiv-mobile-3.jpg) (800×12042)<br>[events-archiv-mobile-4.jpg](events-archiv-mobile-4.jpg) (800×12042)<br>[events-archiv-mobile-5.jpg](events-archiv-mobile-5.jpg) (800×12042)<br>[events-archiv-mobile-6.jpg](events-archiv-mobile-6.jpg) (800×7775) | sichtgeprüft; Höhe unterschiedlich, daher kein Pixelratio |
| `events-buchen` | mobile | 390×7126 | 390×7212 | [events-buchen-mobile.jpg](events-buchen-mobile.jpg) (800×7254) | sichtgeprüft; Höhe unterschiedlich, daher kein Pixelratio |
| `kritisches-denken` | mobile | 390×1500 | 390×1500 | [kritisches-denken-mobile.jpg](kritisches-denken-mobile.jpg) (800×1542) | pixelidentisch |
| `lebenssinn` | mobile | 390×1752 | 390×1752 | [lebenssinn-mobile.jpg](lebenssinn-mobile.jpg) (800×1794) | pixelidentisch |
| `mitglied-werden` | mobile | 390×2748 | 390×2748 | [mitglied-werden-mobile.jpg](mitglied-werden-mobile.jpg) (800×2790) | pixelidentisch |
| `okkultismus` | mobile | 390×1714 | 390×1714 | [okkultismus-mobile.jpg](okkultismus-mobile.jpg) (800×1756) | pixelidentisch |
| `pseudomedizin` | mobile | 390×1567 | 390×1567 | [pseudomedizin-mobile.jpg](pseudomedizin-mobile.jpg) (800×1609) | pixelidentisch |
| `pseudopaedagogik` | mobile | 390×2061 | 390×2061 | [pseudopaedagogik-mobile.jpg](pseudopaedagogik-mobile.jpg) (800×2103) | pixelidentisch |
| `pseudowissenschaft` | mobile | 390×3878 | 390×3878 | [pseudowissenschaft-mobile.jpg](pseudowissenschaft-mobile.jpg) (800×3920) | pixelidentisch |
| `religion` | mobile | 390×2368 | 390×2368 | [religion-mobile.jpg](religion-mobile.jpg) (800×2410) | pixelidentisch |
| `sekten` | mobile | 390×1969 | 390×1969 | [sekten-mobile.jpg](sekten-mobile.jpg) (800×2011) | pixelidentisch |
| `spiritualitaet` | mobile | 390×1556 | 390×1556 | [spiritualitaet-mobile.jpg](spiritualitaet-mobile.jpg) (800×1598) | pixelidentisch |
| `stellen` | mobile | 390×844 | 390×844 | [stellen-mobile.jpg](stellen-mobile.jpg) (800×886) | pixelidentisch |
| `team` | mobile | 390×10458 | 390×10458 | [team-mobile.jpg](team-mobile.jpg) (800×10500) | pixelidentisch |
| `themen` | mobile | 390×5722 | 390×5722 | [themen-mobile.jpg](themen-mobile.jpg) (800×5764) | pixelidentisch |
| `touren` | mobile | 424×3040 | 424×3040 | [touren-mobile.jpg](touren-mobile.jpg) (800×2838) | sichtgeprüft; Diff-Anteil 0.0679478 |
| `verschwoerungsideologie` | mobile | 390×1920 | 390×1920 | [verschwoerungsideologie-mobile.jpg](verschwoerungsideologie-mobile.jpg) (800×1962) | pixelidentisch |
| `werte` | mobile | 390×1612 | 390×1612 | [werte-mobile.jpg](werte-mobile.jpg) (800×1654) | pixelidentisch |

## Einordnung der sichtgeprüften Abweichungen

- `index` Desktop/mobil und `touren` Desktop/mobil: ausschliesslich die dokumentierten Korrekturen defekter Bildpfade (`STERBEN-1q`, Logo-Pfad sowie 14 Touren-Bildpfade).
- `beratung`, `lebenssinn`, `stellen` Desktop: minimale Text-Rendering-/Antialiasing-Abweichungen in einzelnen Textzeilen; Inhalt, Umbrüche der Sections, Bilder und Gesamthöhe bleiben gleich.
- `events`, `events-archiv`, `events-buchen`: Die Altsite zeigt ihre Varianten über Tabs auf `/events`; Statamic nutzt die ausdrücklich erlaubten drei URLs. Zusätzliche deutsche Monatsüberschriften und die geänderte Navigation erklären die Höhendifferenzen. Bei den langen Archiven sind die side-by-side-Abschnitte deshalb nicht zeilenweise deckungsgleich; Karteninhalte, Bilder und Footer wurden über alle Abschnitte sichtgeprüft.
- Die Event-Sortierung folgt dem technischen Datum aus TICKET-002, nicht der manuellen Reihenfolge der Legacy-PHP-Datei.
