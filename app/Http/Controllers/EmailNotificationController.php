<?php

namespace App\Http\Controllers;

use App\Services\EmailExpiryNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class EmailNotificationController extends Controller
{
    public function test(EmailExpiryNotificationService $notifications): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            return back()->with('error', 'Your account does not have a valid email address. Please update it in Profile.');
        }

        try {
            if (! $notifications->sendTest($user)) {
                return back()->with('error', 'No expired ingredients or items expiring within the next 3 days were found.');
            }

            return back()->with('success', "Test expiry email sent to {$user->email}.");
        } catch (Throwable $e) {
            Log::error('Test expiry email failed.', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', $this->mailErrorMessage($e));
        }
    }

    private function mailErrorMessage(Throwable $exception): string
    {
        $message = strtolower($exception->getMessage());

        if (str_contains($message, 'authentication') || str_contains($message, 'username and password')) {
            return 'Gmail rejected the login. Please confirm the Gmail App Password and mail account.';
        }

        if (str_contains($message, 'connection') || str_contains($message, 'socket') || str_contains($message, 'timed out')) {
            return 'Could not connect securely to Gmail SMTP. Check firewall, antivirus, or network access.';
        }

        return 'Email could not be sent. Please check the mail error log for details.';
    }
}
