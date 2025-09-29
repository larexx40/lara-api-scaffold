protected $listen = [
    \Illuminate\Mail\Events\MessageSent::class => [
        \App\Listeners\LogSentMessage::class,
    ],
    \Illuminate\Mail\Events\MessageFailed::class => [
        \App\Listeners\LogFailedMessage::class,
    ],
];