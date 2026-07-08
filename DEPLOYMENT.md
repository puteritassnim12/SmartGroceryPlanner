# Smart Grocery Planner - Hostinger Deployment Guide

## Overview
This guide covers deploying the Smart Grocery Planner Laravel application to Hostinger shared hosting.

---

## Prerequisites

- Hostinger hosting account with PHP 8.1+ support
- MySQL database
- Domain name configured
- SSH access (recommended)

---

## Step 1: Prepare Local Project

```bash
# Install dependencies for production
composer install --optimize-autoloader --no-dev

# Build frontend assets
npm run build

# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

---

## Step 2: Database Setup on Hostinger

1. Go to **Hostinger hPanel → Databases → MySQL Databases**
2. Create new database (note the name)
3. Create a database user with full privileges
4. Note the credentials:
   - Database name
   - Username  
   - Password
   - Host (usually `localhost` or `mysql.hostinger.com`)

---

## Step 3: Upload Files

### Option A: File Manager (Easy)
1. Zip your project folder (exclude `node_modules` and `vendor`)
2. Upload to `public_html` via hPanel File Manager
3. Extract the zip file

### Option B: FTP/SFTP (Recommended)
1. Use FileZilla or similar
2. Connect using Hostinger FTP credentials
3. Upload all files to `public_html`

### Option C: Git (Advanced)
```bash
# SSH into Hostinger
ssh your-username@your-domain.com

# Clone repository
cd public_html
git clone your-repository-url .
```

---

## Step 4: Configure Environment

1. Copy `.env.example` to `.env`
2. Update the following values:

```env
APP_NAME="Smart Grocery Planner"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_HOST=localhost
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

OPENAI_API_KEY=your_openai_key
TELEGRAM_BOT_TOKEN=your_telegram_bot_token
TELEGRAM_WEBHOOK_URL=https://your-domain.com/api/telegram/webhook
```

3. Generate application key:
```bash
php artisan key:generate
```

---

## Step 5: Run Migrations

```bash
php artisan migrate --force
```

If you have seeders:
```bash
php artisan db:seed --force
```

---

## Step 6: Configure Public Directory

Laravel's `public` folder needs to be the web root.

### Option A: Move public contents (Shared Hosting)
1. Move contents of `public/` to `public_html/`
2. Edit `public_html/index.php`:

```php
// Change this line
require __DIR__.'/../vendor/autoload.php';
// To this (adjust path as needed)
require __DIR__.'/smartgrocery/vendor/autoload.php';

// Change this line  
$app = require_once __DIR__.'/../bootstrap/app.php';
// To this
$app = require_once __DIR__.'/smartgrocery/bootstrap/app.php';
```

### Option B: Use .htaccess Redirect
Create `public_html/.htaccess`:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

---

## Step 7: Set Permissions

```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

---

## Step 8: Configure SSL

1. Go to **hPanel → SSL/TLS**
2. Enable Let's Encrypt SSL (free)
3. Force HTTPS redirect in `.htaccess`:

```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

---

## Step 9: Set Up Telegram Webhook

After deployment, run this once to register the webhook:

```bash
# Via SSH or web-based terminal
php artisan tinker
>>> app(App\Services\TelegramService::class)->setWebhook('https://your-domain.com/api/telegram/webhook');
```

---

## Step 10: Configure Cron Jobs

Go to **hPanel → Cron Jobs** and add:

```
* * * * * cd /home/username/public_html && php artisan schedule:run >> /dev/null 2>&1
```

This runs Laravel scheduler every minute, which triggers:
- Daily Telegram expiry alerts at 9:00 AM

---

## Troubleshooting

### 500 Internal Server Error
- Check `storage/logs/laravel.log` for errors
- Verify permissions on storage and bootstrap/cache
- Ensure `.env` file exists and APP_KEY is set

### Database Connection Failed
- Verify database credentials in `.env`
- Check if MySQL server is running
- Try `localhost` vs `127.0.0.1` for DB_HOST

### Assets Not Loading
- Run `npm run build` before uploading
- Check if `public/build` folder exists
- Verify APP_URL is correct in `.env`

### Telegram Notifications Not Working
- Verify TELEGRAM_BOT_TOKEN is correct
- Check webhook URL is accessible
- Test with: `php artisan telegram:send-expiry-alerts`

---

## Maintenance Commands

```bash
# Clear all caches
php artisan optimize:clear

# Rebuild caches for production
php artisan optimize

# Run migrations for updates
php artisan migrate --force

# View scheduled tasks
php artisan schedule:list
```

---

## Environment Variables Reference

| Variable | Description | Required |
|----------|-------------|----------|
| APP_URL | Your production domain | Yes |
| DB_DATABASE | Hostinger database name | Yes |
| DB_USERNAME | Database user | Yes |
| DB_PASSWORD | Database password | Yes |
| OPENAI_API_KEY | OpenAI API key for AI features | Yes |
| TELEGRAM_BOT_TOKEN | Telegram bot token | Yes |
| TELEGRAM_WEBHOOK_URL | Full webhook URL | Yes |
