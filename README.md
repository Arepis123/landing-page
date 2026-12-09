# Enigmatic Solutions landing page

Marketing site for enigmaticsolutions.online, built on Laravel 12, Livewire, Flux UI and Flux UI Pro, Tailwind CSS 4.
Visual effects are Blade/Alpine/CSS ports of 21st.dev community components: Spotlight, Aurora background,
Border Beam, Shimmer Button, Marquee, Number Ticker, Word Rotate, Blur Fade, Spotlight Card and Dithered Footer.

## Run locally

```bash
composer install        # needs auth.json with your Flux Pro licence (git-ignored)
npm install && npm run build
php artisan migrate
php artisan admin:create   # your admin account, asked for name, e-mail and password
php artisan serve
```

## Admin

Sign in at `/admin` to manage the site without touching code:

| Screen | What it does |
| --- | --- |
| Enquiries | Every contact form message, saved even if the e-mail to `CONTACT_EMAIL` fails. Search, mark read, reply by e-mail or WhatsApp. |
| Progress pages | One page per client at `/progress/{link}`: modules with progress and status, and a roadmap. New pages start as drafts that only signed-in admins can open. All progress pages are kept out of search results. |
| Landing page | Hero, technology strip, figures, selected work, capability table, automation, process, before/after and FAQ. Saved sections replace the defaults in `app/Support/LandingContent.php`; "Undo all edits" goes back to them. |
| Company & card | Company details (laid over `config/site.php`) and the `/card` name, title, links and photo. |
| Team | Invite people by e-mail. Everyone on the team has full access. Invitation links work for 7 days. |

There is no public sign-up. The first account comes from `php artisan admin:create`; invite everyone else from Team.
Forgotten passwords are reset from the sign-in page, which needs working e-mail (see Production below).

## Where to edit

| What | File |
| --- | --- |
| Company name, e-mail, phone, SSM | Admin > Company & card (defaults in `config/site.php`; domain via `SITE_DOMAIN` in `.env`) |
| Landing page text, projects, FAQ | Admin > Landing page (defaults in `app/Support/LandingContent.php`) |
| Page layout, headings and the services section | `resources/views/welcome.blade.php` |
| Client progress pages | Admin > Progress pages (layout in `resources/views/progress/show.blade.php`) |
| Contact form and validation | `app/Livewire/ContactForm.php`, `resources/views/livewire/contact-form.blade.php` |
| Enquiry e-mail template | `resources/views/mail/contact-inquiry.blade.php` |
| Logo mark, favicon, share image | `public/images/brand/` (made from `public/Enigmatic Solutions Tech Logo.png`), shown via `resources/views/components/landing/logo.blade.php` |
| Colours and effects | `resources/css/app.css`, `resources/js/app.js` |

## Production

Enquiries are e-mailed to `CONTACT_EMAIL` (admin@enigmaticsolutions.online). Locally `MAIL_MAILER=log` writes them to
`storage/logs/laravel.log`. In production set real SMTP or Brevo credentials, for example:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://enigmaticsolutions.online
MAIL_MAILER=smtp
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS=admin@enigmaticsolutions.online
```

## Contact form spam protection

- Hidden honeypot field, a 3-second minimum fill time, 3 enquiries per IP per 10 minutes, and CSRF protection.
- Cloudflare Turnstile: create a widget at dash.cloudflare.com > Turnstile for your domain, then set
  `TURNSTILE_SITE_KEY` and `TURNSTILE_SECRET_KEY` in `.env`. Leave both empty to switch Turnstile off.
  The local `.env` uses Cloudflare's test keys, which always pass and show a "For testing only" strip.

After each deploy run `php artisan migrate --force` and then `php artisan optimize`. Tests: `php artisan test`.

Uploaded card photos are kept in `storage/app/private/card`, so keep the `storage` folder between deploys.
