<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GeneralMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $customSubject;
    public $customView;

    public function __construct($data, $subject, $view)
    {
        $this->data          = $data;
        $this->customSubject = $subject;
        $this->customView    = $view;
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->customSubject);
    }

    public function content(): Content
    {
        return new Content(
            view: $this->customView,
            with: $this->data,
        );
    }
}