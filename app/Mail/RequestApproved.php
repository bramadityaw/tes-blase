<?php

namespace App\Mail;

use App\Models\Approval;
use App\Models\Request;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RequestApproved extends Mailable
{
    use Queueable, SerializesModels;

    protected Request $request;

    /**
     * Create a new message instance.
     */
    public function __construct(
        protected Approval $approval,
    ) {
        $this->request = $this->approval->request;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Permintaan #' . $this->request->code . " diterima",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'requests.mail.approved',
            with: [
                'code' => $this->request->code,
                'requester' => $this->request->requester,
                'approver' => $this->request->currentApprover,
                'sent_date' => Carbon::parse($this->approval->email_sent_at),
                'comment' => $this->approval->comment,
                'url' => route('request.show', $this->request),
            ],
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
