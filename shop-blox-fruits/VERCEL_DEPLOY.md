# Deploy Laravel shop on Vercel

This project is Laravel 10 / PHP 8.1+, so it must run as a PHP web server. The included `Dockerfile.vercel` uses FrankenPHP on PHP 8.3 and builds the Vite assets.

## Vercel project settings

- Repository: `nxphuc126-star/shopphudb4`
- Production branch: `main`
- Root Directory: `shop-blox-fruits`
- The `Dockerfile.vercel` file must be in that root directory.
- Use the Container runtime if Vercel asks for a framework/runtime choice.

## Required environment variables

Set these in Vercel Project Settings -> Environment Variables:

- `APP_KEY`: a Laravel key generated for this deployment (run `php artisan key:generate --show` locally and copy the output).
- `APP_URL`: the deployed HTTPS domain.
- `APP_ENV`: `production`
- `APP_DEBUG`: `false`
- `LOG_CHANNEL`: `stderr`
- `DB_CONNECTION`: `mysql` or `pgsql`
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`: credentials for an external managed database.
- `SESSION_DRIVER`: preferably `database` when the sessions migration exists, otherwise configure a shared session store.
- `CACHE_DRIVER`: configure a shared cache store for multi-instance production use.

Do not commit a real `.env`, database password, payment secret, or API token.

## Important runtime limitations

Vercel container instances are stateless and can scale to multiple instances. Do not rely on local container storage for user uploads, product images, sessions, or other data that must survive deployments/scale-down. Configure an S3-compatible object-storage disk for uploads and use a managed external database/cache.

Run Laravel migrations against the external database as a separate one-off deployment step. Queue workers and scheduled tasks need a separate worker/scheduler service; they do not run continuously inside this HTTP container.

Laravel 10 is end-of-life for security fixes. Plan an upgrade to a supported Laravel version before using this shop for real customer accounts or payments.
