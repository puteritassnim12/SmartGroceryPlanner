<?php

namespace App\Console\Commands;

use App\Services\TelegramService;
use Illuminate\Console\Command;

class SendTelegramExpiryAlerts extends Command
{
    protected $signature = 'telegram:expiry-alerts {--days=3 : Number of days ahead to check}';
    protected $description = 'Legacy alias for telegram:send-expiry-alerts';

    public function handle(TelegramService $telegram): int
    {
        $days = max(0, (int) $this->option('days'));
        $count = $telegram->sendExpiryAlerts($days);

        $this->info("Sent {$count} expiry alert notification(s).");

        return self::SUCCESS;
    }
}
