<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DefaultMailer extends Mailable
{
    use Queueable, SerializesModels;
    protected string $subjectLine;
    protected string $viewTemplate;
    protected array $data;

    /**
     * Create a new message instance.
     */
    public function __construct(string $subjectLine, string $viewTemplate, array $data = [])
    {
        $this->subjectLine = $subjectLine;
        $this->viewTemplate = $viewTemplate;
        $this->data = $data;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject($this->subjectLine)
            ->view($this->viewTemplate)
            ->with($this->data);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectLine,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: $this->viewTemplate,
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

    /**
     * Called if the queued mail job fails permanently (after retries).
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('DefaultMailer: Queued mail failed', [
            'to'      => collect($this->to)->map(fn($addr) => $addr['address'])->all(),
            'subject' => $this->subjectLine,
            'error'   => $exception->getMessage(),
        ]);
    }
}
