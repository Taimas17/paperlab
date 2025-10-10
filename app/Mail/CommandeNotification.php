<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CommandeNotification extends Mailable
{
    use Queueable, SerializesModels;
    public $commande;
    public $items;

    public function __construct($commande, $items)
    {
        $this->commande = $commande;
        $this->items = $items;
    }

    public function build()
    {
        return $this->view('emails.commande')
                    ->subject('Confirmation de votre commande')
                    ->with(['commande' => $this->commande,
                    'items' => $this->items]);
    }


    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Commande Notification',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.commande',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
