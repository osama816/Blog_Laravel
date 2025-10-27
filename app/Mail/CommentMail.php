<?php

namespace App\Mail;

use App\Models\comment;
use App\Models\post;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CommentMail extends Mailable
{
    use Queueable, SerializesModels;

    public $comment;
    public $post;
    public $commenter;
    public $isReply;

    /**
     * Create a new message instance.
     */
    public function __construct(comment $comment, post $post, User $commenter, bool $isReply = false)
    {
        $this->comment = $comment;
        $this->post = $post;
        $this->commenter = $commenter;
        $this->isReply = $isReply;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->isReply ? 
            'New Reply on Your Comment - ' . $this->post->title :
            'New Comment on Your Post - ' . $this->post->title;

        return new Envelope(
            from: new Address('oe98515@gmail.com', config('app.name')),
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.create_comment',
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
