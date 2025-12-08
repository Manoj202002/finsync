<?php

namespace App\Mail\CommunicationMaster;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $messageBody;
    public array $storedPaths;   // ✅ renamed

    public function __construct(string $subjectLine, string $messageBody, array $storedPaths = [])
    {
        $this->subject($subjectLine);
        $this->messageBody = $messageBody;
        $this->storedPaths = $storedPaths;   
    }

    public function build()
    {
        $email = $this
            ->markdown('emails.communication_master.send_update')
            ->with([
                'body' => $this->messageBody,
            ]);

        foreach ($this->storedPaths as $storedPath) {
            $absolutePath = storage_path('app/public/' . $storedPath);
            if (file_exists($absolutePath)) {
                $email->attach($absolutePath);
            }
        }

        return $email;
    }
}