<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;

class SendWelcomeEmailAfterVerification
{
    /**
     * Handle the event.
     */
    public function handle(Verified $event): void
    {
        // Kirim email welcome setelah verifikasi berhasil
        Mail::to($event->user->email)->send(new WelcomeEmail($event->user));
    }
}
