# Inhalts-Inventur der hbbk-Altsite

## 1. Quelle und Vollständigkeit

- **Quelle:** `/media/sf_hostmount/hbbk-Website/`
- **Repo-Kopie:** `alt-site/`
- **Übernahme:** rekursiv mit `cp -a`; keine Datei umbenannt, gelöscht oder inhaltlich verändert.
- **Vergleich:** `diff -qr /media/sf_hostmount/hbbk-Website /home/andreas/ki-projekte/hbbk/alt-site` ohne Ausgabe; Quelle und Kopie sind inhaltlich identisch.
- **Umfang je Seite:** 351 Dateien, 197.736.621 Bytes, 14 Verzeichnisse inklusive Wurzelverzeichnis, keine Symlinks.

### Dateianzahl je Extension

Die Zählung ist case-insensitiv. `.htaccess` und `xxx.htaccess` werden gemeinsam als `htaccess` gezählt. JPG und JPEG bleiben als unterschiedliche Extensions ausgewiesen.

| Extension | Dateien |
|---|---:|
| JPG | 98 |
| ICS | 60 |
| WEBP | 53 |
| PNG | 52 |
| PHP | 33 |
| JPEG | 28 |
| PDF | 9 |
| SVG | 9 |
| HTACCESS | 2 |
| ODT | 2 |
| CSS | 1 |
| DB | 1 |
| ICO | 1 |
| JS | 1 |
| WEBMANIFEST | 1 |
| **Gesamt** | **351** |

## 2. Ordnerstruktur

Die Zahlen bezeichnen Dateien direkt im jeweiligen Verzeichnis, nicht rekursiv.

```text
alt-site/                         34 Dateien im Root
├── cal/                          60 Dateien (ICS)
├── css/                           1 Datei
├── img/                         129 Dateien direkt
│   ├── logos/                    39 Dateien
│   └── tours/                     0 Dateien direkt
│       ├── 202605_SkepKon/       12 Dateien
│       ├── 202606_Ebenalp/       16 Dateien
│       ├── 20260709_Alp_Sigel/   22 Dateien
│       └── 202607_Hoher_Kasten/  18 Dateien
├── inc/                           7 Dateien (PHP-Includes)
├── js/                            1 Datei
├── pdf/                          10 Dateien (9 PDF, 1 DB)
└── rsc/                           2 Dateien (ODT)
```

## 3. Vollständige Seiten im Root

Es gibt **25 vollständige HTML-Seiten als PHP-Dateien**. Hinzu kommt ein Formular-Endpunkt, der unten gesondert geführt wird. Es existieren keine HTML-, HTM- oder PHTML-Dateien. Die extensionlosen URLs werden laut `.htaccess` auf die entsprechenden PHP-Dateien umgeschrieben.

| Dateiname | Seite / Inhalt |
|---|---|
| `index.php` | Startseite: Humanistisches Bildungs- und Begegnungszentrum Konstanz; Angebot, aktuelle Events, Leitbild, Kooperationspartner, Kontakt und Impressum |
| `begegnung.php` | Begegnung: Safe Space, Vernetzung und geplante Sektenaussteiger-Gruppe |
| `beratung.php` | Beratung: vertrauliche Erst- und Folgeberatung, Abgrenzung zur Psychotherapie |
| `bibliothek.php` | Bibliothek: Bibliotheksbestand und LibraryThing-Katalog |
| `bildung.php` | Bildung: Vorträge, Workshops, Arbeitsplätze, Bibliothek und Angebote für Bildungseinrichtungen |
| `esoterik.php` | Themenseite Esoterik |
| `ethik.php` | Themenseite Ethik und Moral |
| `events.php` | Events und Veranstaltungen; einzige eigenständige Events-Seite mit drei Tabs |
| `extremismus.php` | Themenseite Religiöser Extremismus |
| `kritisches-denken.php` | Themenseite Kritisches Denken |
| `lebenssinn.php` | Themenseite Lebenssinn |
| `mitglied-werden.php` | Mitglied werden: Mitgliedsantrag, Beitragsarten und Vereinsdokumente |
| `okkultismus.php` | Themenseite Okkultismus |
| `pseudomedizin.php` | Themenseite Pseudomedizin |
| `pseudopaedagogik.php` | Themenseite Pseudopädagogik |
| `pseudowissenschaft.php` | Themenseite Pseudowissenschaft |
| `religion.php` | Themenseite Religion |
| `sekten.php` | Themenseite Sekten |
| `spiritualitaet.php` | Themenseite Spiritualität |
| `stellen.php` | Ehrenamtliche Ausschreibungen für Social Media und Video |
| `team.php` | Teammitglieder mit Porträts und Kurzbeschreibungen |
| `themen.php` | Übersichtsseite mit Links zu 14 Themenseiten |
| `touren.php` | Informelle Aktivitäten außerhalb des hbbk und Fotogalerien |
| `verschwoerungsideologie.php` | Themenseite Verschwörungs-Ideologie |
| `werte.php` | Themenseite Werte |

**Titel-Auffälligkeit:** `index.php`, `themen.php`, `stellen.php` und `touren.php` verwenden denselben generischen `<title>`; ihre unterschiedliche Bedeutung ergibt sich aus dem Inhalt.

## 4. Formular-Endpunkt und gemeinsame Includes

Diese Dateien sind keine eigenständigen Inhaltsseiten:

| Dateiname | Rolle |
|---|---|
| `contact-form.php` | POST-Endpunkt für das Kontaktformular aus `index.php`; validiert Turnstile und versendet E-Mail; keine HTML-Seite und kein `<title>` |
| `inc/head.php` | Gemeinsamer Head-Include; enthält außerdem `sendMail()` für Reservierungen/Voranmeldungen |
| `inc/header.php` | Gemeinsame Desktop- und Mobil-Navigation einschließlich Events-Link |
| `inc/footer.php` | Gemeinsamer Footer |

## 5. Events-Inventur

### Seiten und Inhalts-Partials

| Dateiname | Rolle und Einbindestatus |
|---|---|
| `events.php` | Einzige eigenständige Events-Seite; Buttons für **Aktuelle Events**, **Vergangene Events** und **Events Buchen**, Include-Kette sowie JavaScript für Tabs und aufklappbare Beschreibungen |
| `inc/future-events.php` | Aktiv eingebundenes Partial `#future-events`; 12 Event-Cards, Eintrittspreise, Hinweise zu Filmaufnahmen, Newsletter und Programm-PDFs |
| `inc/past-events.php` | Aktiv eingebundenes Partial `#past-events`; 72 Event-Cards für vergangene Veranstaltungen |
| `inc/book-events.php` | Aktiv eingebundenes Partial `#book-events`; buchbare Bilderbuchkino-Angebote und Vorträge mit vorbereiteten `mailto:`-Buchungslinks |
| `inc/past-events_ohne_Eventlinks.php` | Nicht referenzierte Alternativ-/Altfassung von `#past-events`; 29 Event-Cards; kein eigenes HTML-Dokument |

Die Include-Kette in `events.php` lautet:

```php
include __DIR__ . '/inc/future-events.php';
include __DIR__ . '/inc/past-events.php';
include __DIR__ . '/inc/book-events.php';
```

### „Events buchen“ – exakte Dateizuordnung

- **Fachliche Seite:** **Events buchen**
- **Derzeitiger UI-Button:** **Events Buchen** in `events.php`
- **Content-Datei:** **`inc/book-events.php`**
- **Umgebende Seite/URL:** `events.php` beziehungsweise `/events`, Tab `#book-events`
- **Wichtig:** Es gibt derzeit **keine eigenständige Root-Datei** wie `book-events.php` oder `events-buchen.php` und keine separate Buchungs-URL. `inc/book-events.php` ist ein Partial ohne `<html>`, `<head>` oder `<title>`. Für TICKET-002 ist dies die Ausgangsquelle der künftig eigenen statischen Seite.

### Weitere Events-Bestände und Verweise

- `cal/`: 60 ICS-Kalenderdateien; dies sind Veranstaltungs-Exporte, keine Webseiten.
- `inc/future-events.php`: Preistabelle (8 € / 5 € / 0 €), Newsletter-Hinweis und Verweise auf die Programmflyer `pdf/HBBK Flyer 2026 - Erstes Halbjahr.pdf` und `pdf/HBBK Flyer 2026 - Zweites Halbjahr.pdf`.
- `index.php`: Abschnitt „Events und Meldungen“ mit direkten Ankerlinks auf Events.
- `bildung.php`: Link zur Events-Übersicht.
- `inc/header.php`: Navigationslink `/events`.
- `inc/head.php`: JavaScript-Funktion für Reservierungen/Voranmeldungen.
- `css/styles.css`: gemeinsame Event- und Tab-Gestaltung, unter anderem `.tab`, `.tab-content`, `.event-title`, `.event-description` und `.more-less-btn`.

## 6. Dokumentierte Auffälligkeiten – unverändert übernommen

Diese Befunde sind Bestandsdokumentation, keine im Rahmen von TICKET-001 vorgenommenen Korrekturen:

1. `inc/past-events.php` und `inc/past-events_ohne_Eventlinks.php` verwenden beide `id="past-events"`; nur die erste Datei wird von `events.php` eingebunden.
2. `index.php` referenziert `img/STERBEN-1q`; vorhanden ist `img/STERBEN-1q.png`.
3. Beide Past-Event-Dateien referenzieren `img/logo-kritisches-denken.webp`; vorhanden ist `img/logos/logo-kritisches-denken.webp`.
4. Nur die Alternativdatei `inc/past-events_ohne_Eventlinks.php` referenziert `img/LogoKNfD2026.svg`; vorhanden ist `img/logos/LogoKNfD2026.svg`.

Alle Dateien und Verweise wurden entsprechend der 1:1-Vorgabe unverändert übernommen.
