<?php

namespace App\Mail\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Timer;

class InviteMail extends Mailable
{
    use Queueable, SerializesModels;

    public $inviteCode;
    public $timer;
    public $url;
    public $linkRegister;

    /**
     * Create a new message instance.
     */
    public function __construct(Timer $timer, $invite)
    {
        $this->inviteCode = $invite;
        $this->timer = $timer;
        $this->url = route('dashboard.timer.index');
        $this->linkRegister = route('register', ['invite' => $invite]);
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invite Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.user.invite',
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
