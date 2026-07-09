# Deploying insurancebyfrank.com (Laravel 10 on cPanel)

This app is **production-configured** — no localhost. Domain: **https://insurancebyfrank.com**

---

## What was built

- **Quote questionnaire** (homepage) now really submits: validates → saves to MySQL →
  emails the visitor a polished confirmation (with Frank's digital business card) →
  emails Frank a full lead notification (with the uploaded declaration file attached).
- **Private lead dashboard** at **`/frank`** — every submission shows up. Login is a single
  admin (Frank), credentials live in `.env`.
- All page imagery is self-hosted (no external dependencies).

---

## 1. Upload the files

Upload the **entire project** (including the `vendor/` folder — cPanel has no Composer/terminal)
to your account, e.g. into `/home/insuranc/frankapp`.

**Point the domain's document root at the `public` folder:**
cPanel → **Domains** → (insurancebyfrank.com) → set Document Root to `frankapp/public`.

> Alternative if you can't change the docroot: move everything **inside** `public/` into
> `public_html/`, move the rest of the app to `/home/insuranc/frankapp`, and in
> `public_html/index.php` change the two `require __DIR__.'/../...'` paths to point at
> `/home/insuranc/frankapp/...`.

## 2. Database user

The database `insuranc_frank` and user `insuranc_frankuser` already exist. In
cPanel → **MySQL Databases**, make sure the user is **added to the database with ALL PRIVILEGES**.
(Password is already in `.env`.)

## 3. Create the table (no terminal needed)

cPanel → **phpMyAdmin** → select the **`insuranc_frank`** database → **SQL** tab →
paste the contents of **`database/sql/install.sql`** → **Go**.

## 4. Email (cPanel Email Accounts)

The mailbox **`noreply@insurancebyfrank.com`** has been created and its password is already
in `.env` — nothing to do here. Confirmation emails are sent **from** this address
(host `mail.insurancebyfrank.com`, port 465 SSL).
New-lead alerts go to Frank's business inbox: `FRANK_NOTIFY_EMAIL=Frank.Pyasso@FarmersAgency.com`.

## 5. Folder permissions

Make these writable by the web server (cPanel File Manager → Permissions → 755, or 775 if needed):

```
storage/            (and everything under it)
bootstrap/cache/
```

Uploaded declaration files are stored **privately** in `storage/app/declarations` and are only
downloadable from inside the dashboard — they are never publicly exposed.

## 6. Frank's business card in the email (optional but recommended)

The confirmation email already renders a clean digital business card. To also embed the exact
printed card, upload the card image to:

```
public/assets/service-card.jpg
```

It will automatically appear in every confirmation email.

## 7. Go live & test

1. Visit `https://insurancebyfrank.com` and submit the quote form.
2. Confirm the visitor confirmation + Frank's notification arrive.
3. Log in at `https://insurancebyfrank.com/frank` and confirm the lead is listed.

---

## Login credentials (also in `.env`)

| What | Value |
|------|-------|
| Dashboard URL | `https://insurancebyfrank.com/frank` |
| Dashboard email | `Frank.Pyasso@FarmersAgency.com` |
| Dashboard password | see `ADMIN_PASSWORD` in the server's `.env` — change it there anytime |
| DB name / user | see `DB_DATABASE` / `DB_USERNAME` in the server's `.env` |
| Sending mailbox | `noreply@insurancebyfrank.com` (password already set in `.env`) |

> To change the dashboard password later, just edit `ADMIN_PASSWORD` in `.env` — no database change needed.

## Notes

- `.env` is set to `APP_ENV=production`, `APP_DEBUG=false`.
- No `php artisan` commands are required on the server; the app runs without cached config.
- If you ever move the app and links look wrong, confirm `APP_URL=https://insurancebyfrank.com` in `.env`.
