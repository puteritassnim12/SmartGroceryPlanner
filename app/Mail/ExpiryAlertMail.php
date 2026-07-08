<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class ExpiryAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;

    public Collection $ingredients;

    public function __construct(User $user, Collection $ingredients)
    {
        $this->user = $user;
        $this->ingredients = $ingredients;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Smart Grocery Expiry Alert',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.expiry-alert',
            with: [
                'user' => $this->user,
                'ingredients' => $this->ingredients,
            ],
        );
    }
}
