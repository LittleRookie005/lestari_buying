<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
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

    public function build()
    {
        $mail = $this->view($this->customView)
                     ->subject($this->customSubject)
                     ->with([
                         'data'    => $this->data,
                         'subject' => $this->customSubject,
                     ]);

        foreach ($this->data['_attach_files'] ?? [] as $f) {
            if (file_exists($f['path'])) {
                $mail->attach($f['path'], ['as' => $f['name']]);
            }
        }

        return $mail;
    }
}