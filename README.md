# Subscription Management System (SMS)

PHP 8.1+ (PDO) · MySQL 8 / MariaDB 10.4+ · Bootstrap 5 · Cashfree (INR) · GST invoices (CGST+SGST / IGST) · cron jobs.
Built from `01_BRD.md`, `02_PRD.md`, `03_FRD.md`, `04_TASKS.md`.

## Features
- **Customers**: register / login / forgot-reset password, browse plans, buy and renew via Cashfree, dashboard with status + days left + grace notice, purchase history, HTML GST invoice download, profile (billing state + optional GSTIN), change password.
- **Admin (single account)**: dashboard, plan CRUD (activate/deactivate, delete only if never purchased), coupon codes (percentage or fixed discount, activate/deactivate), customers (search, block/unblock, manual cancel with note), orders and payments lists with filters, revenue report with CSV export, **Settings** (business details, GSTIN, SAC, GST rate/mode/on-off, grace days, support details, gateway toggle, logo).
- **Payments**: `PaymentGatewayInterface` + `CashfreeGateway` (hosted checkout, server-verified return, signed webhook, amount validation, idempotent on gateway payment id). `PayPalGateway` is a disabled stub (PayPal cannot take INR).
- **GST**: exclusive/inclusive pricing, CGST+SGST for same state, IGST otherwise, UTGST for UTs without a legislature; CGST+SGST always sum exactly to total tax; rates, split and business details are frozen on each order/invoice.
- **Coupons**: admin-managed fixed or percentage codes for purchases and renewals; discounts are revalidated when creating an order and applied before GST. There are no expiry dates or usage limits.
- **Lifecycle**: `active -> grace (15 days, configurable) -> expired`; renewal in grace extends from the original end date, after grace from the payment date. Access is allowed in `active` and `grace`.
- **Public pages and SEO**: service-specific pages use descriptive URLs such as `/ai-development` and `/website-deployment`; hosting plans are listed separately at `/web-hosting`. Old public URLs redirect to their clean replacements. The public site uses the canonical non-www hostname `papermuglab.com`.
- **Order emails**: customers are notified about order status changes using the configured system email transport. Paid-order confirmations include an HTML invoice attachment, removed after the send attempt. Paid, failed, and refunded transitions use their detailed notifications; other status changes use a generic update email.
- **Admin event emails**: new registrations, orders, payment outcomes/refunds, and order status changes are sent to `no-reply@papermuglab.com` through PHP `mail()`, using the configured sender address.
- **Cron**: status updates, reminder emails (7d, 1d, grace start, grace ends tomorrow, expired), stale pending-order cancellation, and refunded-order cancellation 12 hours after the refund is recorded. Refunds immediately email the customer and cancel subscription access; order status changes from Refunded to Canceled after 12 hours. Emails are de-duplicated via `email_logs.ref_key`.

## Requirements
PHP 8.1+ with `pdo_mysql`, `curl`, `mbstring`, `fileinfo` · MySQL 8 / MariaDB 10.4+ · HTTPS in production · cron access.

## Install
```bash
cp .env.example .env                    # set APP_PROFILE=local or production; replace production placeholders
mysql -u USER -p DBNAME < database/schema.sql
mysql -u USER -p DBNAME < database/seed.sql
php cli/seed_admin.php                  # creates THE admin (only one allowed). Then delete ADMIN_PASSWORD from .env
```
For an existing installation, run the applicable SQL files in `database/migrations/` before deploying. Apply `20261218_add_insight_likes.sql` once before enabling Insights likes (safe to run again). The feature stores only article-specific hashed browser identifiers and uses a first-party reaction cookie created on an explicit like action. If the migration has not run, articles remain readable and reaction counts are hidden until the table is available. Apply `20261113_add_manual_payment_gateway.sql` before using the admin action to mark an order paid manually, `20261113_add_refund_status.sql` before recording refunds, `20261113_add_cashfree_gateway.sql` for Cashfree, `20261113_add_admin_mail_settings.sql` for sender settings, and `20261113_use_php_mail_remove_smtp_settings.sql` to remove SMTP settings and switch existing SMTP mode to PHP `mail()`. The Cashfree migration adds the checkout-session field, enables Cashfree, disables Razorpay, and cancels unpaid legacy Razorpay orders. Existing Razorpay orders and payments remain available as history.
Point the web root at **`/public`** (recommended). On shared hosting where you cannot, the root `.htaccess` forwards to `/public` and blocks `app/`, `config/`, `storage/` etc.
Make `storage/` and `public/uploads/` writable by the web user.

The `.env.example` contains separate `*_LOCAL` and `*_PRODUCTION` values. Set `APP_PROFILE=local` on your development copy and `APP_PROFILE=production` on the live copy; each setting is selected from the matching profile. For XAMPP in `htdocs/sms`, the local URL is `http://localhost/sms`; adjust it if using a virtual host or another port. Production defaults to HTTPS and debug output is disabled. Never use the local profile or test payment keys on the live server. Keep each environment's database separate.

Local dev with PHP's built-in server: `php -S localhost:8000 -t public public/index.php` (set `APP_URL_LOCAL=http://localhost:8000`).
Locally, you can try the whole flow with `CASHFREE_MOCK=true` (ignored when `APP_ENV=production`) and **Admin > Settings > System email > Log only** (emails, including reset links, go to `storage/logs/mail.log`).

### Google reCAPTCHA setup
1. In Google reCAPTCHA Admin Console, create a **reCAPTCHA v2 Checkbox** key for the site's hostnames.
2. Set `RECAPTCHA_SITE_KEY` and `RECAPTCHA_SECRET_KEY` in the server `.env`.
3. The checkbox is required for login, registration, and project enquiry submissions. Verification fails closed if the keys are missing or Google's verification endpoint is unavailable.

### First-time setup in the admin panel
Log in at `/login`, open **Admin > Settings** and fill in: business name/address, **business state**, **GSTIN**, **SAC code**, GST rate, price mode, support details. Then add plans under **Plans** and optional discount codes under **Coupons**. (Checkout is blocked until the business state is set while GST is enabled.)

### System email setup
Open **Admin > Settings > System email** and choose **PHP mail()** to send system notifications using the host's configured PHP mail transport, or **Log only** for development. Set the sender email and name. PHP `mail()` depends on the hosting provider's mail configuration and may require them to enable outgoing mail; this application does not configure an SMTP server.

## Cashfree setup
1. In Cashfree Merchant Dashboard, obtain the Client ID and Client Secret for the environment you will use. Configure `CASHFREE_CLIENT_ID`, `CASHFREE_CLIENT_SECRET`, and `CASHFREE_ENV` (`sandbox` or `production`) in the server `.env`; do not commit credentials.
2. Add the website domain in Cashfree's allowed/whitelisted domains, and use matching sandbox or production credentials. Checkout session creation and payment status lookups are performed server-to-server.
3. Configure the webhook URL as `https://YOUR-DOMAIN/webhook/cashfree` and subscribe to payment success and failure events. The application validates `x-webhook-timestamp` and `x-webhook-signature` using the Cashfree Client Secret. For local testing, expose the webhook with a secure tunnel.
4. Test with `CASHFREE_ENV=sandbox` and sandbox keys first. For production, switch to production credentials and `CASHFREE_ENV=production`; keep `CASHFREE_MOCK=false`.
The browser return (`/payment/callback/cashfree`) fetches payment state from Cashfree and is not trusted as proof by itself. A correctly signed webhook is also accepted; both paths are idempotent.

## Cron (crontab -e)
```
10 0 * * *  /usr/bin/php /path/to/cron/expire_subscriptions.php
0  9 * * *  /usr/bin/php /path/to/cron/send_reminders.php
5  * * * *  /usr/bin/php /path/to/cron/cancel_pending_orders.php
*/5 * * * * /usr/bin/php /path/to/cron/cancel_refunded_orders.php
```
Also schedule a daily DB backup, e.g. `0 2 * * * mysqldump --single-transaction -u USER -pPASS DB | gzip > /backups/sms-$(date +\%F).sql.gz`

## Tests
```bash
php tests/run.php        # unit tests: GST maths, rounding, month-end dates, grace/renewal rules (no DB)
python3 tests/e2e.py     # end-to-end against a running dev server + fresh DB (see header of the file)
```

## Layout
```
public/            front controller, assets, uploads (script execution blocked)
app/Core           router, DB, session, CSRF, auth, validator
app/Controllers    public/auth/account/checkout + Admin/*
app/Services       Tax, Coupon, Subscription, Payment, Invoice, Email, Notification, Settings
app/Gateways       PaymentGatewayInterface, Cashfree, PayPal (stub)
app/Views          Bootstrap templates (output escaped with e())
cron/ cli/ database/ config/ storage/ tests/
```

## Security notes
PDO prepared statements everywhere · `password_hash` + rehash · session ID regenerated on login, HttpOnly/SameSite cookies (Secure on HTTPS) · CSRF token on every POST (gateway endpoints use signature verification instead) · login lockout (5 fails / 15 min) · ownership checks in SQL (`user_id = session user`) for orders, invoices, subscriptions · admin routes behind role middleware · one-admin rule enforced in code and by a unique DB constraint · secrets only in `.env` · CSV export neutralises formula injection · uploaded logo validated by real MIME type, random name, no script execution in `/uploads`.

## Known limits / next steps
- Phase 1 scope only: INR, Indian billing addresses, coupons have no expiry dates or redemption limits, no auto-recurring billing, no automatic in-app refunds.
- A customer buying the same plan twice gets two subscriptions (they should use *Renew*); change if you prefer to block this.
- Access control for your actual product: use `SubscriptionService::userHasAccessToPlan($userId, $planId)` (true in `active` and `grace`).
- Have your CA confirm GSTIN, SAC code, invoice wording and the invoice numbering series before go-live.

### Google Analytics (GA4)

Paper Mug Lab's production measurement ID defaults to `G-1L6296CN7E` on papermuglab.com (including www) when `GA_MEASUREMENT_ID_PRODUCTION` is absent or blank. Local installs remain disabled unless an ID is explicitly configured. To override the default, set the profile-specific measurement ID; to disable the direct GA4 tag, set it to `off` and leave the GTM container ID blank. The existing cookie-consent loader initializes GA4 only after acceptance, sends one explicit page view, and keeps the private-page exclusions. GTM is disabled by default even when a container ID is present. For the approved rollout procedure, see [GTM and GA4 hosting tracking](docs/gtm-ga4-hosting.md). The direct tag remains active on eligible pages until GTM is explicitly enabled; the Spark trial retains its isolated direct GA4 implementation.

Run `php tests/ga4-config.test.php` and `node tests/clarity-consent.test.js` to test configuration and consent behavior.

