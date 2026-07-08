<?php

namespace App\Console\Commands;

use App\Services\TelegramService;
use Illuminate\Console\Command;

class SendExpiryAlerts extends Command
{
    protected $signature = 'telegram:send-expiry-alerts
                            {--days=3 : Number of days ahead to check for expiring items}';

    protected $description = 'Send Telegram notifications for expired and soon-to-expire ingredients';

    public function handle(TelegramService $telegram): int
    {
        $days = max(0, (int) $this->option('days'));

        $this->info("Sending expiry alerts for items expiring within {$days} days...");

        $sentCount = $telegram->sendExpiryAlerts($days);

        $this->info("Sent {$sentCount} expiry alert notification(s).");

        return self::SUCCESS;
    }
}
