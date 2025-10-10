<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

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
- Migrations are not executed by default.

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
