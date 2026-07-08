<?php

namespace App\Http\Controllers;

use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TelegramController extends Controller
{
    protected TelegramService $telegram;

    public function __construct(TelegramService $telegram)
    {
        $this->telegram = $telegram;
    }

    public function setup()
    {
        $user = Auth::user();
        $isConnected = !empty($user->telegram_chat_id);
        $linkUrl = $this->telegram->generateLinkUrl($user);
        $startCommand = $this->telegram->generateStartCommand($user);

        return view('telegram.setup', compact('isConnected', 'linkUrl', 'startCommand'));
    }

    public function disconnect()
    {
        Auth::user()->update(['telegram_chat_id' => null]);

        return redirect()
            ->route('telegram.setup')
            ->with('success', 'Telegram account disconnected successfully. You can connect it again anytime.');
    }

    public function webhook(Request $request)
    {
        Log::info('Telegram webhook hit', $request->all());

        $result = $this->telegram->handleWebhook($request->all());

        return response()->json([
            'ok' => true,
            'result' => $result,
        ]);
    }

    public function testNotification()
    {
        $user = Auth::user();

        if (!$user->telegram_chat_id) {
            return back()->with('error', 'Please connect your Telegram account first.');
        }

        $message = "<b>Test Notification</b>\n\n";
        $message .= "This is a test message from Smart Grocery.\n";
        $message .= "If you received this, your Telegram connection is working.";

        if ($this->telegram->sendMessage((string) $user->telegram_chat_id, $message)) {
            return back()->with('success', 'Test notification sent. Check your Telegram.');
        }

        return back()->with('error', 'Failed to send test notification. Please check the bot token and webhook setup.');
    }

    public function syncUpdates()
    {
        $summary = $this->telegram->syncUpdatesOnce();
        Auth::user()->refresh();

        if (Auth::user()->telegram_chat_id) {
            return back()->with('success', 'Telegram connected successfully. You can now send a test notification.');
        }

        if ($summary['updates'] === 0) {
            return back()->with('error', 'No Telegram start message found yet. Send the /start command to the bot, then click Sync again.');
        }

        return back()->with('error', 'Telegram updates were received, but no valid link code was found. Please copy the /start command exactly.');
    }

    public function sendExpiryAlert()
    {
        $user = Auth::user();

        if (!$user->telegram_chat_id) {
            return back()->with('error', 'Please connect your Telegram account first.');
        }

        if (!$this->telegram->sendExpiryAlertToUser($user, 3)) {
            return back()->with('error', 'No expired or soon-to-expire ingredients found, or Telegram failed to send.');
        }

        return back()->with('success', 'Expiry alert sent to your Telegram.');
    }
}
