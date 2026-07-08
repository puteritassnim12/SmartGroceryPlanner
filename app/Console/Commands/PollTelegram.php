<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TelegramService;
use Illuminate\Support\Facades\Log;

class PollTelegram extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'telegram:poll';

    /**
     * The console command description.
     */
    protected $description = 'Manually poll Telegram updates for local development (Simulates Webhook)';

    /**
     * Execute the console command.
     */
    public function handle(TelegramService $telegram): int
    {
        $this->info("🚀 Starting Telegram Polling Mode...");
        
        // Remove webhook first to allow polling
        if ($telegram->deleteWebhook()) {
            $this->info("✅ Webhook removed. Polling enabled.");
        } else {
            $this->error("⚠️ Failed to remove webhook. Polling might fail.");
        }

        $this->info("Press Ctrl+C to stop.");
        
        $offset = 0;

        while (true) {
            $updates = $telegram->getUpdates($offset);

            foreach ($updates as $update) {
                $updateId = $update['update_id'];
                $offset = $updateId + 1; // Confirm we processed this

                $this->info("Received update ID: {$updateId}");

                // Pass to existing webhook logic
                // Wrap in array 'message' structure if needed, but handleWebhook expects full structure usually
                $result = $telegram->handleWebhook($update);
                
                if ($result) {
                    $this->info("Processed: {$result}");
                }
            }

            // Sleep to prevent tight loop overload
            sleep(1);
        }

        return Command::SUCCESS;
    }
}
