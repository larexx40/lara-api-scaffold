<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Events\MessageFailed;

class LogFailedMessage
{
    public function __construct()
    {
        //
    }

    public function handle(MessageFailed $event): void
    {
        Log::error('MailService: Mail failed at transport level', [
            'to'      => $event->message->getTo(),
            'subject' => $event->message->getSubject(),
            'error'   => $event->exception?->getMessage(),
        ]);
    }
}
