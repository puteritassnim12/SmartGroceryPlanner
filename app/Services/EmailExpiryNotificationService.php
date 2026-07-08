<?php

namespace App\Services;

use App\Mail\ExpiryAlertMail;
use App\Models\EmailAlertLog;
use App\Models\Ingredient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EmailExpiryNotificationService
{
    public function expiringIngredientsFor(User $user): Collection
    {
        $today = Carbon::today();

        return Ingredient::query()
            ->where('user_id', $user->id)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<=', $today->copy()->addDays(3))
            ->orderBy('expiry_date')
            ->orderBy('ingredient_name')
            ->get()
            ->each(function (Ingredient $ingredient) use ($today) {
                $days = $today->diffInDays(Carbon::parse($ingredient->expiry_date)->startOfDay(), false);

                if ($days < 0) {
                    $daysExpired = abs($days);
                    $ingredient->expiry_status = $daysExpired === 1
                        ? 'Expired Yesterday'
                        : "Expired {$daysExpired} Days Ago";
                } else {
                    $ingredient->expiry_status = match ($days) {
                        0 => 'Expires Today',
                        1 => 'Expires Tomorrow',
                        default => "Expires in {$days} days",
                    };
                }
            });
    }

    public function sendTest(User $user): bool
    {
        $ingredients = $this->expiringIngredientsFor($user);

        if ($ingredients->isEmpty()) {
            return false;
        }

        Mail::to($user->email)->send(new ExpiryAlertMail($user, $ingredients));

        return true;
    }

    public function sendToUser(User $user, bool $force = false): string
    {
        if (! filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            return 'skipped';
        }

        $today = Carbon::today()->toDateString();
        $existingLog = EmailAlertLog::where('user_id', $user->id)
            ->whereDate('alert_date', $today)
            ->first();

        if (! $force && $existingLog?->status === 'sent') {
            return 'duplicate';
        }

        $ingredients = $this->expiringIngredientsFor($user);

        if ($ingredients->isEmpty()) {
            return 'skipped';
        }

        try {
            Mail::to($user->email)->send(new ExpiryAlertMail($user, $ingredients));

            EmailAlertLog::updateOrCreate(
                ['user_id' => $user->id, 'alert_date' => $today],
                ['status' => 'sent', 'sent_at' => now(), 'error_message' => null]
            );

            return 'sent';
        } catch (Throwable $e) {
            EmailAlertLog::updateOrCreate(
                ['user_id' => $user->id, 'alert_date' => $today],
                ['status' => 'failed', 'sent_at' => null, 'error_message' => $e->getMessage()]
            );

            Log::error('Expiry alert email failed.', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);

            return 'failed';
        }
    }

    public function sendToAllUsers(bool $force = false): array
    {
        $results = ['sent' => 0, 'failed' => 0, 'skipped' => 0, 'duplicate' => 0];

        User::query()
            ->where('role', 'user')
            ->whereNotNull('email')
            ->chunkById(100, function ($users) use (&$results, $force) {
                foreach ($users as $user) {
                    $result = $this->sendToUser($user, $force);
                    $results[$result]++;
                }
            });

        return $results;
    }
}
