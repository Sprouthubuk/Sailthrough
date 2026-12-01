# Sail Through Driving School

Website for Sail Through Driving School: a static Astro front end with a small Laravel app behind it that receives enquiries.

## How it fits together

| Part | Where | What it does |
|---|---|---|
| Front end | `frontend/` | Astro site. Builds to static HTML, one folder per page. |
| Back end | repository root | Laravel 13. One endpoint, `POST /api/enquiries`, which validates the enquiry form, saves it to the `enquiries` table and emails it. |
| Publishing | `scripts/build-frontend.sh` | Builds Astro and copies the result into Laravel's `public/` folder, so one web root serves both. |

The web server serves the static pages directly. Only `/api/*` reaches PHP. `routes/web.php` has a fallback that serves the same static pages through PHP, for servers that send every request to `index.php`.

Everything in `public/` except `index.php` and `.htaccess` is build output and is git-ignored.

## Pages

| URL | File |
|---|---|
| `/` | `frontend/src/pages/index.astro` |
| `/about/` | `about.astro` |
| `/driving-lessons/` | `driving-lessons/index.astro` |
| `/driving-lessons/new-drivers/`, `some-experience/`, `anxious-drivers/`, `advanced/`, `refresher/` | `driving-lessons/*.astro` |
| `/areas/` | `areas.astro` |
| `/reviews/` | `reviews.astro` |
| `/faq/` | `faq.astro` |
| `/contact/` | `contact.astro` |
| `/privacy/`, `/thank-you/`, 404 | `privacy.astro`, `thank-you.astro`, `404.astro` |

Shared pieces: `src/layouts/Layout.astro` (head, SEO tags), `src/components/Header.astro`, `Footer.astro`, `EnquiryForm.astro`, and `src/data/site.ts` (phone, email, menu, towns).

The list of areas in the enquiry form lives in two places that must match: `frontend/src/data/site.ts` and `config/sailthrough.php`.

## Run it locally

```bash
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate
bash scripts/build-frontend.sh
php artisan serve
```

Open http://localhost:8000. With `MAIL_MAILER=log`, enquiry emails are written to `storage/logs/laravel.log`.

To work on the front end with live reload: `cd frontend && npm install && npm run dev`. The form needs the Laravel app running to submit.

Tests: `php artisan test`.

## Deploy on Laravel Forge

1. **Create the site.** New site on the server, project type Laravel, web directory `/public`, PHP 8.3 or newer.
2. **Connect the repository.** `Sprouthubuk/Sailthrough`, branch `main`. Leave "Install Composer dependencies" on.
3. **Create a database** for the site in Forge (MySQL).
4. **Set the environment** (Site → Environment):

   ```
   APP_NAME="Sail Through Driving School"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://the-site-address

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_DATABASE=...
   DB_USERNAME=...
   DB_PASSWORD=...

   ENQUIRY_TO=info@sailthroughdriving.com
   SITE_NOINDEX=true

   MAIL_MAILER=smtp
   MAIL_HOST=...
   MAIL_PORT=587
   MAIL_USERNAME=...
   MAIL_PASSWORD=...
   MAIL_FROM_ADDRESS="website@sailthroughdriving.com"
   MAIL_FROM_NAME="Sail Through Driving School"
   ```

   Then run `php artisan key:generate --force` once from the site's Commands panel if Forge has not set `APP_KEY`.
5. **Set the deploy script** (Site → Deployments) to:

   ```bash
   cd $FORGE_SITE_PATH
   git pull origin $FORGE_SITE_BRANCH
   bash deploy.sh
   ```

   `deploy.sh` installs Composer packages, builds the Astro site with Node, runs migrations and caches config. The server needs Node 20 or newer, which Forge servers include.
6. **Add SSL** (Let's Encrypt) and deploy.

`APP_URL` is used for canonical links and the sitemap, so the site must be redeployed after it changes.

### Staging and launch

`SITE_NOINDEX=true` adds a noindex tag to every page and makes `robots.txt` block all crawlers. Keep it on for a preview site. For launch, set `SITE_NOINDEX=false`, set `APP_URL` to the live domain, and deploy.

## Before launch

- Mail settings so enquiries reach the inbox, and a test enquiry sent from the live form.
- Mike's final bio on the About page.
- Photos for the towns on the Areas page (`.town-thumb` blocks are placeholders), and New Forest photos if wanted.
- Licences for the stock photos in `frontend/public/images/`, or replacements.
- Mike's review of the privacy notice in `privacy.astro`, including the 12-month retention period stated there.
- Confirmation of the "DBS checked" claim on the home page.
