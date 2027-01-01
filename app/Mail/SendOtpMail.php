<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Setting;

class SendOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $settings;

    public function __construct($otp)
    {
        $this->otp = $otp;
        $this->settings = Setting::first();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Security Verification Code - GearX',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.send-otp',
        );
    }
}