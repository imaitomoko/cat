<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;

class LessonNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mailData;

    /**
     * Create a new message instance.
     */
    public function __construct($mailData)
    {
        $this->mailData = $mailData;
    }

    
    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        if (empty($this->mailData['attachment'])) {
        return [];
    }

        $path = storage_path(
            'app/public/' . $this->mailData['attachment']
        );

        if (!file_exists($path)) {
            \Log::error('添付ファイルが見つかりません: ' . $path);
            return [];
        }

        return [
            Attachment::fromPath($path),
        ];
    }

    public function build()
    {

        return $this->subject($this->mailData['subject'])
                    ->view('admin.mail.lesson_notification')
                    ->with([
                        'subject' => $this->mailData['subject'],
                        'body' => $this->mailData['body'],
                        'attachmentUrl' => isset($this->mailData['attachment'])
                            ? asset('storage/' . $this->mailData['attachment'])
                            : null,
                    ]);
    }
}
