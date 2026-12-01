# Rapsoltech Intergrated Solutions — Website

The company website: Laravel 12, Blade, Tailwind CSS 4, Alpine.js, built with Vite.

- Fonts: Nunito Sans (body), Kumbh Sans (headings)
- Brand colours: navy `#0A1628`, gold `#FEC00F`

## Run it locally

```
composer install
npm install
php artisan serve
npm run dev
```

Locally `MAIL_MAILER=log`, so form emails are written to `storage/logs/laravel.log` instead of being sent.

Run the tests with `php artisan test`.

## Where things live

| What | Where |
| --- | --- |
| Pages | `resources/views/*.blade.php`, home page sections in `resources/views/partials/` |
| Navbar, footer, WhatsApp button, cookie banner | `resources/views/components/` |
| Services (pages and navbar dropdown) | `app/Http/Controllers/ServicesController.php` |
| Job openings | `app/Http/Controllers/CareersController.php` |
| Contact form | `app/Http/Controllers/ContactController.php`, `resources/views/contact.blade.php` |
| Newsletter form (footer) | `app/Http/Controllers/NewsletterController.php`, `resources/views/components/footer.blade.php` |
| Emails the site sends | `app/Mail/`, `resources/views/emails/` |
| Colours, fonts, large-screen scaling | `resources/css/app.css` |

## Email

The contact form, the footer newsletter form and job applications each send an email to the address in
`CONTACT_EMAIL` (default `inquiries@rapsoltechconsulting.co.ke`). Replying to one of those emails goes straight to the
person who filled in the form.

All three forms are limited to 5 submissions a minute per visitor and carry a hidden honeypot field against bots.

## Deploying to cPanel

The site is uploaded as two zip files. The application goes in a folder **next to** `public_html`, and only the
public files go **inside** `public_html`. That split is what keeps `.env`, the logs and uploaded CVs out of reach of
visitors.

### On your computer

1. Stop `npm run dev` if it is running, then build the assets: `npm run build`
2. Build the upload files: `php deploy/build-package.php`

This writes two files to `deploy/out/`:

- `1-rapsoltech-app.zip` — the application, with a production `.env` already inside
- `2-public_html.zip` — the public files

### In cPanel

1. **PHP version** — open *Select PHP Version* (or *MultiPHP Manager*) and set the domain to PHP 8.2 or newer.
2. **Mailboxes** — under *Email Accounts*, make sure both `info@` (the site sends from it) and `inquiries@` (the site
   delivers to it) exist. Click *Connect Devices* on `info@` to see its SMTP host and port.
3. **Upload the application** — in *File Manager*, go to your home folder (the one that *contains* `public_html`).
   Upload `1-rapsoltech-app.zip`, right-click it, *Extract*. You now have a `rapsoltech` folder beside `public_html`.
4. **Upload the public files** — open `public_html`. If an old site is there, move its files into a backup folder
   first. Upload `2-public_html.zip` and extract it there. `index.php` and `.htaccess` must sit directly inside
   `public_html` (turn on *Settings > Show Hidden Files* to see `.htaccess`).
5. **Mail password** — open `rapsoltech/.env` (hidden file), right-click, *Edit*. Check `MAIL_HOST`, `MAIL_PORT` and
   `MAIL_USERNAME` against what *Connect Devices* showed, and type the mailbox password after `MAIL_PASSWORD=`.
   If the password contains `#` or spaces, wrap it in double quotes. Save.
6. **HTTPS** — under *SSL/TLS Status*, run AutoSSL for the domain, then switch on *Force HTTPS Redirect* under
   *Domains*. The site writes all its links as `https`, so it will look unstyled until the certificate is active.
7. **Delete the two zip files** from the server.

### Check it is working

- Open the home page, a service page and `/contact`. They should load fully styled.
- Send the contact form and the footer Subscribe form, and check both emails arrive at `inquiries@`.
- Open `https://your-domain/.env`. It must show the 404 page.

### If something is wrong

| What you see | Cause |
| --- | --- |
| Blank page or "500" | PHP is older than 8.2, or `rapsoltech/storage` is not writable (set folders to 755). The reason is written to `rapsoltech/storage/logs/`. |
| Page loads with no styling | HTTPS is not active yet, or `public_html/build/` was not uploaded. |
| Home page works, other pages 404 | `.htaccess` is missing from `public_html`. |
| "Sorry, we could not send your message" | Wrong SMTP details in `.env`. The exact error is in `rapsoltech/storage/logs/`. |
| Form shows "This page has expired" | The page was left open for hours; refresh and resend. If it happens every time, HTTPS is not active. |

### Updating the site later

Rebuild both zips, then replace the contents of `rapsoltech` (keep its `.env` and `storage` folder) and of
`public_html`. If the site still shows the old version, delete the files inside `rapsoltech/bootstrap/cache` and
`rapsoltech/storage/framework/views`.

## Not live yet

- **Blog** — switched off in `routes/web.php` because its articles are still sample content. Notes on bringing it
  back are in that file.
