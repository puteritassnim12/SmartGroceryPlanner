# Telegram Hosting Setup

Use this checklist after uploading the project to Hostinger.

## 1. Set environment values

Set these values in `.env` on hosting:

```env
APP_URL=https://your-domain.com
APP_TIMEZONE=Asia/Kuala_Lumpur
TELEGRAM_BOT_TOKEN=your_bot_token
TELEGRAM_BOT_USERNAME=your_bot_username
TELEGRAM_WEBHOOK_URL=https://your-domain.com/telegram/webhook
```

The webhook URL must be HTTPS.

## 2. Set Telegram webhook

Run this once after deployment:

```bash
php artisan telegram:setup-webhook
```

Or pass the URL directly:

```bash
php artisan telegram:setup-webhook https://your-domain.com/telegram/webhook
```

## 3. Add Hostinger cron job

Laravel schedules only run when cron calls `schedule:run`.

Add a cron job that runs every minute:

```bash
* * * * * /usr/bin/php /home/USERNAME/domains/your-domain.com/public_html/artisan schedule:run >> /dev/null 2>&1
```

Adjust the PHP path and project path to match Hostinger.

## 4. Test the flow

1. Log in to Smart Grocery.
2. Open Telegram Notifications.
3. Click Connect Telegram.
4. Press Start in Telegram.
5. Return to Smart Grocery and click Send Test Notification.
6. Click Send Expiry Alert Now after adding an expired or soon-to-expire ingredient.

Daily alerts run at 9:00 AM Malaysia time.
