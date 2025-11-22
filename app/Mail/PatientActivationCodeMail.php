<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PatientActivationCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $code,
        public string $canal,
        public string $expiresAt,
    ) {
    }

    public function build()
    {
        return $this->subject('Votre code d’activation DocteurCardio')
            ->view('emails.patient_activation_code');
    }
}
