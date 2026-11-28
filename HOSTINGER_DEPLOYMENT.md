# Hostinger Shared / Cloud Hosting Deployment Checklist

## 1. Directory Layout (`public_html` Compatible)
1. Upload the project folder (`eventflow-saas/`) **above** `public_html` (e.g., `/home/u123456789/eventflow/`).
2. Move or symlink the contents of `eventflow-saas/public/*` into `/home/u123456789/domains/yourdomain.com/public_html/`.
3. Update `/public_html/index.php` paths to point to the core folder:
   ```php
   require __DIR__.'/../../eventflow/vendor/autoload.php';
   $app = require_once __DIR__.'/../../eventflow/bootstrap/app.php';
   ```
   *(Or on Hostinger hPanel -> Websites -> Advanced -> Git / Document Root, simply point your domain's document root directly to `eventflow-saas/public` if available!)*

## 2. Production `.env` Setup
Copy `.env.example` to `.env` and set:
- `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://yourdomain.com`
- `APP_TIMEZONE=Asia/Kolkata` (ensures 1-day-before reminders fire at 09:00 AM, 02:00 PM, and 07:00 PM IST)
- `DB_CONNECTION=mysql` with your Hostinger hPanel MySQL database, username, and password
- `QUEUE_CONNECTION=database`, `SESSION_DRIVER=database`, `CACHE_STORE=database`

Run:
```bash
php artisan key:generate
php artisan migrate --seed --force
php artisan storage:link
php artisan optimize
```
*(No SSH? Import `database/eventflow_mysql.sql` directly into Hostinger **phpMyAdmin -> Import**. It creates all MySQL tables and seeds the Super Admin, 3 Plans + Free Trial, Default Settings, and Demo Organizer.)*
*(If SSH is unavailable for `storage:link`, create a symlink via Hostinger File Manager or a one-time `symlink('/home/u123456789/eventflow/storage/app/public', '/home/u123456789/domains/yourdomain.com/public_html/storage')`.)*

## 3. Hostinger Single Cron Job (Required for Emails, Reminders & Trial Purge)
In **Hostinger hPanel -> Advanced -> Cron Jobs**, choose **Custom (`* * * * *`)** and paste:
```bash
* * * * * /usr/bin/php /home/u123456789/eventflow/artisan schedule:run >> /dev/null 2>&1
```
This single cron job automatically executes `routes/console.php`:
- `queue:work --stop-when-empty` (every minute — sends Instant QR Pass & PDF Ticket emails)
- `events:send-reminders` (every 15 minutes — sends 10d, 5d, and 3x 1d-before alerts)
- `trial:purge-expired` (hourly — permanently deletes expired 5-day free trial data)

## 4. Razorpay & HTTPS (Mobile Gate Camera Requirement)
- Enable **Free SSL (HTTPS)** in Hostinger hPanel (required by mobile browsers for `html5-qrcode` camera access).
- Login as Super Admin (`/login` -> `admin@eventflow.test` / `Admin@12345` — **change password immediately!**).
- Go to **Razorpay, SMTP & Trial Settings**, enter your Razorpay Key ID, Secret, and Webhook Secret.
- In Razorpay Dashboard -> Webhooks, add: `https://yourdomain.com/webhooks/razorpay` subscribed to `payment.captured` and `order.paid`.
