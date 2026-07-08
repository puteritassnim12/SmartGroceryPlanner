<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected string $botToken;
    protected string $apiUrl;

    public function __construct()
    {
        $this->botToken = (string) config('services.telegram.bot_token');
        $this->apiUrl = "https://api.telegram.org/bot{$this->botToken}";
    }

    public function sendMessage(string $chatId, string $message, array $options = []): bool
    {
        if ($this->botToken === '') {
            Log::error('TelegramService: Bot token is not configured.');
            return false;
        }

        try {
            $response = Http::post("{$this->apiUrl}/sendMessage", array_merge([
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ], $options));

            if ($response->successful() && $response->json('ok', false)) {
                Log::info("TelegramService: Message sent to {$chatId}");
                return true;
            }

            Log::error('TelegramService: Failed to send message - ' . $response->body());
            return false;
        } catch (\Throwable $e) {
            Log::error('TelegramService: Exception - ' . $e->getMessage());
            return false;
        }
    }

    public function sendExpiryAlerts(int $daysAhead = 3): int
    {
        $sentCount = 0;
        $users = User::whereNotNull('telegram_chat_id')->get();

        foreach ($users as $user) {
            if ($this->sendExpiryAlertToUser($user, $daysAhead)) {
                $sentCount++;
            }
        }

        Log::info("TelegramService: Sent {$sentCount} expiry alerts");
        return $sentCount;
    }

    public function sendExpiredItemsAlert(User $user): bool
    {
        return $this->sendExpiryAlertToUser($user, 0);
    }

    public function sendExpiryAlertToUser(User $user, int $daysAhead = 3): bool
    {
        if (!$user->telegram_chat_id) {
            return false;
        }

        $items = $this->getExpiringItems($user, $daysAhead);

        if ($items->isEmpty()) {
            Log::info("TelegramService: No expiry items for user {$user->id}");
            return false;
        }

        return $this->sendMessage(
            (string) $user->telegram_chat_id,
            $this->buildExpiryMessage($items)
        );
    }

    protected function getExpiringItems(User $user, int $daysAhead = 3)
    {
        return Ingredient::where('user_id', $user->id)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<=', Carbon::today()->addDays($daysAhead))
            ->orderBy('expiry_date')
            ->get();
    }

    protected function buildExpiryMessage($items): string
    {
        $today = Carbon::today();
        $message = "<b>Smart Grocery Expiry Alert</b>\n\n";
        $message .= "The following items are expired or expiring soon:\n\n";

        foreach ($items as $item) {
            $expiryDate = Carbon::parse($item->expiry_date)->startOfDay();

            if ($expiryDate->lt($today)) {
                $daysAgo = $expiryDate->diffInDays($today);
                $expiryText = $daysAgo === 1 ? 'expired yesterday' : "expired {$daysAgo} days ago";
            } else {
                $daysLeft = $today->diffInDays($expiryDate);
                $expiryText = match ($daysLeft) {
                    0 => 'expires today',
                    1 => 'expires tomorrow',
                    default => "expires in {$daysLeft} days",
                };
            }

            $message .= "- <b>" . e($item->ingredient_name) . "</b> ({$expiryText})\n";
        }

        $message .= "\n<i>Use these ingredients soon to reduce waste.</i>";
        $message .= "\n\n<a href=\"" . rtrim(config('app.url'), '/') . "/recipes/recommendation\">Check recipe recommendations</a>";

        return $message;
    }

    public function handleWebhook(array $data): ?string
    {
        Log::info('Telegram Webhook Received:', $data);

        if (!isset($data['message'])) {
            return null;
        }

        $message = $data['message'];
        $chatId = (string) $message['chat']['id'];
        $text = trim($message['text'] ?? '');

        if (str_starts_with($text, '/start')) {
            $parts = preg_split('/\s+/', $text);

            if (count($parts) > 1) {
                return $this->processLinkCode($chatId, $parts[1]);
            }

            $welcomeMessage = "<b>Welcome to Smart Grocery Bot</b>\n\n";
            $welcomeMessage .= "To receive expiry alerts, link your account from the Smart Grocery website:\n\n";
            $welcomeMessage .= "1. Log in to Smart Grocery website\n";
            $welcomeMessage .= "2. Open Telegram Notifications\n";
            $welcomeMessage .= "3. Click Connect Telegram or send the manual /start command shown there\n\n";
            $welcomeMessage .= "Once connected, you'll receive:\n";
            $welcomeMessage .= "- Daily expiry notifications\n";
            $welcomeMessage .= "- Alerts for items expiring within 3 days\n";
            $welcomeMessage .= "- Recipe suggestions for expiring ingredients";

            $this->sendMessage($chatId, $welcomeMessage);
            return 'welcome_sent';
        }

        if ($text === '/status') {
            $user = User::where('telegram_chat_id', $chatId)->first();

            if ($user) {
                $reply = "<b>Account Linked</b>\n\n";
                $reply .= "Connected to: {$user->email}\n";
                $reply .= "Notifications: Active";
            } else {
                $reply = "<b>Account Not Linked</b>\n\n";
                $reply .= "Please connect your account through the Smart Grocery website.";
            }

            $this->sendMessage($chatId, $reply);
            return 'status_sent';
        }

        if ($text === '/unlink') {
            $user = User::where('telegram_chat_id', $chatId)->first();

            if ($user) {
                $user->update(['telegram_chat_id' => null]);
                $this->sendMessage($chatId, 'Account unlinked successfully. You will no longer receive notifications.');
                return 'unlinked';
            }

            $this->sendMessage($chatId, 'No linked account found.');
            return 'no_account';
        }

        return null;
    }

    public function syncUpdatesOnce(): array
    {
        $this->deleteWebhook();

        $updates = $this->getUpdates(0);
        $lastUpdateId = null;
        $results = [];

        foreach ($updates as $update) {
            $lastUpdateId = $update['update_id'] ?? $lastUpdateId;
            $result = $this->handleWebhook($update);

            if ($result) {
                $results[] = $result;
            }
        }

        if ($lastUpdateId !== null) {
            $this->getUpdates($lastUpdateId + 1);
        }

        return [
            'updates' => count($updates),
            'results' => $results,
            'linked' => count(array_filter($results, fn($result) => $result === 'linked')),
        ];
    }

    protected function processLinkCode(string $chatId, string $linkCode): string
    {
        $userId = $this->validateLinkCode($linkCode);
        $user = $userId ? User::find($userId) : null;

        if (!$user) {
            $this->sendMessage($chatId, 'Invalid link code. Please reconnect from the Smart Grocery website.');
            return 'invalid_code';
        }

        User::where('telegram_chat_id', $chatId)
            ->where('id', '!=', $user->id)
            ->update(['telegram_chat_id' => null]);

        $user->update(['telegram_chat_id' => $chatId]);

        $successMessage = "<b>Success!</b>\n\n";
        $successMessage .= "Your Telegram account is now linked to <b>{$user->email}</b>\n\n";
        $successMessage .= "You will receive:\n";
        $successMessage .= "- Daily expiry alerts at 9:00 AM\n";
        $successMessage .= "- Alerts for expired and soon-to-expire ingredients\n\n";
        $successMessage .= "Commands:\n";
        $successMessage .= "/status - Check connection status\n";
        $successMessage .= "/unlink - Disconnect your account";

        $this->sendMessage($chatId, $successMessage);

        Log::info("TelegramService: User {$user->id} linked to chat {$chatId}");
        return 'linked';
    }

    public function generateLinkUrl(User $user): string
    {
        $botUsername = $this->getBotUsername();

        return "https://t.me/{$botUsername}?start=" . $this->generateLinkCode($user);
    }

    public function generateStartCommand(User $user): string
    {
        return '/start ' . $this->generateLinkCode($user);
    }

    protected function generateLinkCode(User $user): string
    {
        $userId = (string) $user->id;
        $signature = substr(hash_hmac('sha256', $userId, $this->linkSecret()), 0, 24);

        return "{$userId}_{$signature}";
    }

    protected function validateLinkCode(string $linkCode): ?int
    {
        if (preg_match('/^(\d+)_([a-f0-9]{24})$/', $linkCode, $matches)) {
            $expected = substr(hash_hmac('sha256', $matches[1], $this->linkSecret()), 0, 24);

            return hash_equals($expected, $matches[2]) ? (int) $matches[1] : null;
        }

        $legacyUserId = base64_decode($linkCode, true);

        return ctype_digit((string) $legacyUserId) ? (int) $legacyUserId : null;
    }

    protected function linkSecret(): string
    {
        return (string) config('app.key');
    }

    public function getBotUsername(): string
    {
        $configuredUsername = trim((string) config('services.telegram.bot_username'));

        if ($configuredUsername !== '') {
            return ltrim($configuredUsername, '@');
        }

        try {
            $response = Http::get("{$this->apiUrl}/getMe");

            if ($response->successful() && $response->json('ok', false)) {
                return $response->json('result.username') ?? 'SmartGroceryBot';
            }
        } catch (\Throwable $e) {
            Log::error('TelegramService: Failed to get bot info - ' . $e->getMessage());
        }

        return 'SmartGroceryBot';
    }

    public function setWebhook(string $url): bool
    {
        try {
            $response = Http::post("{$this->apiUrl}/setWebhook", [
                'url' => $url,
            ]);

            if ($response->successful() && $response->json('ok', false)) {
                return true;
            }

            Log::error('TelegramService: Failed to set webhook - ' . $response->body());
            return false;
        } catch (\Throwable $e) {
            Log::error('TelegramService: Failed to set webhook - ' . $e->getMessage());
            return false;
        }
    }

    public function getWebhookInfo(): array
    {
        try {
            $response = Http::get("{$this->apiUrl}/getWebhookInfo");

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('TelegramService: Failed to get webhook info - ' . $response->body());
        } catch (\Throwable $e) {
            Log::error('TelegramService: Failed to get webhook info - ' . $e->getMessage());
        }

        return [];
    }

    public function deleteWebhook(): bool
    {
        try {
            $response = Http::post("{$this->apiUrl}/deleteWebhook");

            return $response->successful() && $response->json('ok', false);
        } catch (\Throwable $e) {
            Log::error('TelegramService: Failed to delete webhook - ' . $e->getMessage());
            return false;
        }
    }

    public function getUpdates(int $offset = 0): array
    {
        try {
            $response = Http::get("{$this->apiUrl}/getUpdates", [
                'offset' => $offset,
                'timeout' => 30,
            ]);

            if ($response->successful() && $response->json('ok', false)) {
                return $response->json('result') ?? [];
            }
        } catch (\Throwable $e) {
            Log::error('TelegramService: Failed to get updates - ' . $e->getMessage());
        }

        return [];
    }
}
