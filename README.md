# PaperLab

Boutique en ligne d'emballages et de sacs en papier, développée avec Laravel 11.

Le travail suit les étapes de [`docs/PLAN.md`](docs/PLAN.md), dans l'ordre.

> **Attention :** tout push sur `master` ou `main` déploie en production. On travaille sur une branche.

## Installation en local

Il faut PHP 8.2 ou plus (avec `pdo_sqlite`), Composer et Node 20 ou plus.

```bash
composer install
cp .env.example .env
```

Dans `.env`, pour utiliser SQLite sans serveur de base de données, mettre `DB_CONNECTION=sqlite` et supprimer la ligne `DB_DATABASE`. Mettre aussi `APP_URL=http://localhost:8000`. Pour MySQL, renseigner les lignes `DB_*`.

```bash
touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm ci
npm run build
php artisan serve
```

Le site est alors sur <http://localhost:8000>. `migrate --seed` crée des données de démonstration et un compte administrateur, défini dans `database/seeders/AdminTableSeeder.php` : à n'utiliser qu'en local.

### Administrateurs

Les pages `dashbord/*` sont réservées aux comptes administrateurs. Pour donner l'accès à un compte existant :

```bash
php artisan admin:promouvoir adresse@exemple.com
```

## Tests

```bash
php artisan test
```

Les tests utilisent une base SQLite en mémoire : ils ne touchent pas à la base de travail. Les assets doivent avoir été compilés avec `npm run build`.

## Deployment (Hostinger)

This repository includes a GitHub Actions workflow that builds and deploys the Laravel application to Hostinger hPanel shared hosting over SSH.

### Remote directory layout

- BASE: `/home/u110701636/domains/paperlabgroup.com`
- REMOTE_APP: `${BASE}/app` (full Laravel app including `vendor/`)
- REMOTE_PUBLIC: `${BASE}/public_html` (only the contents of the `public/` directory)

The domain `https://paperlabgroup.com` points to `public_html`. Because the Laravel application resides in a sibling `app/` directory, the deploy process rewrites `public/index.php` in the deployment artifact so its autoload and bootstrap paths point to `../app/...`. The copy of `public/index.php` in Git is never modified.

### GitHub Secrets

Create these repository secrets (values managed outside Git):

- `HOST_SSH_HOST` – SSH host (e.g., `ssh.hostinger.com`)
- `HOST_SSH_PORT` – SSH port (e.g., `65002`)
- `HOST_SSH_USER` – SSH username (e.g., `u110701636`)
- `HOST_SSH_KEY` – Private key for SSH authentication
- `HOST_BASE_PATH` – Remote base path (e.g., `/home/u110701636/domains/paperlabgroup.com`)

`REMOTE_APP` and `REMOTE_PUBLIC` are derived as `${HOST_BASE_PATH}/app` and `${HOST_BASE_PATH}/public_html`.

### How the workflow works

- Triggers on push to `main` or `master`, and supports manual dispatch.
- Builds with PHP 8.2 and Composer (`--no-dev`, optimized autoloader).
- Optionally runs `npm ci && npm run build` if a `build` script exists (Vite output is kept under `public/build`).
- Produces a deploy bundle split into `app/` and `public/`.
- Rewrites `deploy/public/index.php` to load from the sibling `app/` directory and writes a hardened `.htaccess` with HTTPS redirect and Laravel front controller rules.
- Uploads the bundle and deploys via `rsync` over SSH to `${HOST_BASE_PATH}`.
- Post-deploy it fixes permissions and runs safe Laravel cache commands on the server.

Notes:
- The remote `.env` is managed on the server (hPanel/File Manager) and is not part of Git. It is preserved during deploy.
- Migrations are not executed by default. After the `is_admin` migration, promote at least one account with `php artisan admin:promouvoir`, otherwise nobody can open the dashboard.

### First-time server setup

Ensure a valid `.env` exists at `${HOST_BASE_PATH}/app/.env` with at least:

- `APP_ENV=production`
- `APP_URL=https://paperlabgroup.com`
- `APP_DEBUG=false`
- Database credentials (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`)
- `APP_KEY` set to a valid key

Secrets and environment values are managed outside Git via hPanel.

### Post-deploy verification checklist

1. Visit `https://paperlabgroup.com` and confirm a 200 response over HTTPS.
2. No directory listing; routes are handled by Laravel's front controller.
3. Vite assets under `public/build` load without mixed-content warnings.
4. `APP_DEBUG=false` (no debug output on errors).

### Optional future enhancements

- Run database migrations on deploy (with an opt-in flag or manual approval).
- Queue workers via Supervisor.
- Scheduler/cron for `php artisan schedule:run`.
- Zero-downtime deploy strategy using versioned releases and symlinks.
