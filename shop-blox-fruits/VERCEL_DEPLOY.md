# Deploy Laravel shop on Vercel

## Project configuration
- Repository: nxphuc126-star/shopphudb4
- Root Directory: shop-blox-fruits
- Production Branch: main
- Framework: Container (if the dashboard asks)
- Vercel detects Dockerfile.vercel in this project root.

The image uses FrankenPHP with PHP 8.3 and builds Vite assets with Node 22.

## Required Vercel environment variables
Set these in Project Settings -> Environment Variables:
- APP_KEY: generate locally with php artisan key:generate --show; keep it secret.
- APP_ENV=production
- APP_DEBUG=false
- APP_URL=https://YOUR-VERCEL-DOMAIN
- LOG_CHANNEL=stderr
- DB_CONNECTION=mysql (or pgsql)
- DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD: credentials for an external managed database.
- SESSION_DRIVER=database (requires sessions migration) or a shared session service.
- CACHE_DRIVER=database (requires cache tables) or a shared cache service.
- FILESYSTEM_DISK=s3 and S3-compatible credentials if product images/uploads must persist.

Never commit a real .env file, passwords, payment secrets, or API tokens.

## Before first deployment
1. Provision an external MySQL/PostgreSQL database and configure the variables above.
2. Back up the database, then run php artisan migrate --force once against that database from a trusted local environment.
3. Configure persistent object storage for uploaded files. The Vercel container filesystem is ephemeral.
4. Set APP_URL to the deployed domain and redeploy after changing environment variables.

## Runtime limitations
Vercel container instances are stateless and can scale horizontally. Local uploads, SQLite files, file sessions, and file cache are not durable. Queue workers and scheduled tasks need separate services. Test login, purchase, admin, and deposit flows in Preview before using production.

Laravel 10 is end-of-life. Upgrade to a supported Laravel release before using this project with real customer data or payments.
