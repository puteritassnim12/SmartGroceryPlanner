<?php

namespace App\Console\Commands;

use App\Services\EmailExpiryNotificationService;
use Illuminate\Console\Command;

class SendEmailExpiryAlerts extends Command
{
    protected $signature = 'email:send-expiry-alerts {--force : Send again even if today\'s alert was already sent}';

    protected $description = 'Send daily ingredient expiry alerts to registered users by email';

    public function handle(EmailExpiryNotificationService $notifications): int
    {
        $results = $notifications->sendToAllUsers((bool) $this->option('force'));

        $this->info("Sent: {$results['sent']}; skipped: {$results['skipped']}; already sent: {$results['duplicate']}; failed: {$results['failed']}.");

        return $results['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}
