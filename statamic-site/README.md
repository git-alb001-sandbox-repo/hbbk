# hbbk – technische Statamic-Basis

Statamic 6.38 / Laravel 13 auf PHP 8.3. Die technische Basis wurde aus dem
committed Stand `f51efae` von `gbslvbw` übernommen. Dessen Design, Inhalte,
Assets, Users und lokale Konfiguration sind nicht Bestandteil dieses Projekts.

## Lokale Einrichtung

```bash
composer install
cp .env.example .env
APP_RUNNING_IN_CONSOLE=true php8.3 artisan key:generate
APP_RUNNING_IN_CONSOLE=true php8.3 artisan migrate --force
npm install
npm run build
```

## Tests

```bash
APP_RUNNING_IN_CONSOLE=true php8.3 artisan test
```

Die Events-Technik wird in TICKET-002 aufgebaut. HBBK-Design und die
inhaltliche Migration aus `alt-site/` sind für TICKET-003 vorgesehen.
