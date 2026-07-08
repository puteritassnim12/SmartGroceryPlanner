<?php

namespace App\Console\Commands;

use App\Services\TelegramService;
use Illuminate\Console\Command;

class SetupTelegramWebhook extends Command
{
    protected $signature = 'telegram:setup-webhook {url? : Full HTTPS webhook URL}';
    protected $description = 'Set the Telegram webhook URL for this application';

    public function handle(TelegramService $telegram): int
    {
        $url = $this->argument('url') ?: config('services.telegram.webhook_url');

        if (!$url) {
            $this->error('Webhook URL not configured. Set TELEGRAM_WEBHOOK_URL in .env or pass the URL as an argument.');
            return self::FAILURE;
        }

        if (!str_starts_with($url, 'https://')) {
            $this->error('Telegram requires an HTTPS webhook URL.');
            return self::FAILURE;
        }

        $this->info("Setting Telegram webhook to: {$url}");

        if (!$telegram->setWebhook($url)) {
            $this->error('Failed to set Telegram webhook. Check TELEGRAM_BOT_TOKEN and the URL.');
            return self::FAILURE;
        }

        $this->info('Webhook set successfully.');

        $info = $telegram->getWebhookInfo();
        if ($info) {
            $this->line('Webhook info:');
            $this->line(json_encode($info, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        return self::SUCCESS;
    }
}
