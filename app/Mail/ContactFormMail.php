<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Crée une nouvelle instance du message.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Construction du message avec vue personnalisée.
     */
    public function build()
    {
        return $this->subject('Nouveau message de contact')
                    ->view('emails.contact')
                    ->with('data', $this->data);
    }
}
