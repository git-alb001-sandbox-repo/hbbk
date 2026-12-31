# AGENTS.md – Regeln für den CLI-Agenten (Projekt hbbk)

## Projektcharakter

Umstellung der handgestrickten PHP-Site hbbk-bodensee.org auf Statamic.
Wesentlicher Unterschied zu gbsbod/gbslvbw: Das BESTEHENDE hbbk-Design wird
1:1 erhalten. Die gbs-Designfamilie ist KEINE Vorlage. Optische Referenz ist
ausschließlich `alt-site/` im Repo.

## Grundregeln

1. Einfachheitsprinzip: die einfachste Variante bauen; jede bewusste
   Entscheidung im Commit dokumentieren; bei Unsicherheit fragen statt bauen.
2. 1:1 gilt für Design und Inhalte: nichts "verbessern", das Andreas nicht
   angeordnet hat. Bewusste Ausnahmen: Events-Zusammenführung mit
   Zukunft-Filterung und "Ältere"-Archiv (TICKET-002) sowie die statische
   Seite "Events buchen".
3. Teilergebnisse sofort committen und pushen (max. 30 Minuten);
   niemals lange uncommittet arbeiten.
4. Ticketstatus: doing = in Arbeit; done erst NACH Abnahme durch Andreas.
   "durch" heißt nur: vom CLI-Agenten bearbeitet.
5. Kein Code live editieren; content/ wird von Code-Deploys nie berührt.

## Statamic-Fallen (aus gbsbod/gbslvbw übernommen)

- Tree-Dateien (content/trees/) referenzieren Entry-IDs (UUIDs), niemals
  Dateinamen. Bei Struktur-Anomalien (falsche Seite an einer URL, 404)
  ZUERST content/trees/ ansehen.
- Datumsformat locale-fähig: `{{ date iso_format="DD. MMM[.] YYYY" }}`,
  niemals PHP date()-M.
- Neue Assets (FTP/Upload) zeigen Platzhalter, bis der Laravel-Cache geleert
  ist: cache:clear gehört in JEDE Cache-Runde.
- Volle Cache-Runde: cache:clear + statamic:stache:clear + view:clear.
- CP-User: cache:clear + stache:clear VOR make:user; nie zwei User
  gleichzeitig anlegen.
- Serverseitige content/-Zustände (trees) sind im Repo unsichtbar.

## IONOS (gleicher Vertrag wie gbsbod/gbslvbw)

- artisan IMMER mit `php8.3` und Präfix `APP_RUNNING_IN_CONSOLE=true`
  (NUR pro Aufruf, NIEMALS in .env).
- public/.htaccess braucht `Options +SymLinksIfOwnerMatch` und
  `RewriteBase /` (sonst 500 auf allen Rewrite-Requests).
- Cronjobs nur per SSH-Crontab; der Cronjob-Manager im Kundencenter taugt
  nichts (nur HTTP-GET, max. 60 s, keine Stunden-Takte).
- DocRoot auf …/statamic-site/public zeigen lassen.
- PHP-Errorlog per eigener php.ini im DocRoot aktivieren.

## Git

- Push per SSH-Deploy-Key (Key ~/.ssh/hbbk_deploy, ssh-config-Alias
  github-hbbk; Deploy-Keys sind repo-eindeutig, kein Key eines anderen
  Projekts wiederverwenden).
- Commit-Messages mit Ticketnummer: "TICKET-NNN: …".
- .env (APP_KEY!) und Deploy-Pakete (tar.gz) NIEMALS committen.
