<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PatientPasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $code,
        public string $expiresAt,
    ) {}

    public function build(): self
    {
        return $this
            ->subject('Réinitialisation de votre mot de passe')
            ->markdown('emails.password-reset', [
                'name' => $this->name,
                'code' => $this->code,
                'expiresAt' => $this->expiresAt,
            ]);
    }
}