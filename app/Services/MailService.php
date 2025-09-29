<?php

namespace App\Services;

use App\Mail\DefaultMailer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailService
{
    /**
     * Send a mail with given params
     *
     * @param string $to       Recipient email
     * @param string $subject  Subject line
     * @param string $template Partial template name (otp, welcome, reset-password, etc.)
     * @param array  $data     Data passed to the Blade template
     * @param bool   $queue    Whether to queue or send immediately
     */
    public function sendMail(
        string $to,
        string $subject,
        string $template,
        array $data = [],
        bool $queue = true
    ): void {
        Log::info('MailService: Preparing to send mail', [
            'to'       => $to,
            'subject'  => $subject,
            'template' => $template,
            'data'     => $data,
            'queue'    => $queue,
        ]);

        // Merge default/common variables
        $defaultData = [
            'appName'        => config('app.name'),
            'supportEmail'   => config('mail.from.address'),
            'address'        => 'Default Company Address',
            'appDescription' => config('app.description', 'Default app description...'),
            'socialLinks'    => [
                'facebook'  => 'https://facebook.com/myapp',
                'instagram' => 'https://instagram.com/myapp',
                'twitter'   => 'https://twitter.com/myapp',
            ],
            'privacyUrl'     => url('/privacy'),
            'termsUrl'       => url('/terms'),
        ];

        $finalData = array_merge($defaultData, $data);

        $view = "emails.partials.$template";
        $mailable = new DefaultMailer($subject, $view, $finalData);

        try {
            if ($queue) {
                Mail::to($to)->queue($mailable);
                Log::info('MailService: Mail queued', ['to' => $to]);
            } else {
                Mail::to($to)->send($mailable);
                Log::info('MailService: Mail sent', ['to' => $to]);
            }
        } catch (\Exception $e) {
            Log::error('MailService: Mail sending failed', [
                'to'    => $to,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
