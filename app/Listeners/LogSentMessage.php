<?php

namespace App\Listeners;

use IlluminateMailEventsMessageSent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Events\MessageSent;

class LogSentMessage
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(MessageSent $event): void
    {
        Log::info('MailService: Mail successfully sent', [
            'to'      => $event->message->getTo(),
            'subject' => $event->message->getSubject(),
        ]);
    }
}
