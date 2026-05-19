<?php

namespace App\Mail;

use App\Models\Admin;
use App\Models\Approval;
use App\Models\Employee;
use App\Models\Request;
use App\Models\Supervisor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApproveRequest extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Employee $requester,
        public Supervisor|Admin $approver,
        public Request $request,
        public Approval $approval,
    ) {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'no-reply: Permintaan Persetujuan Pengajuan #' . $this->request->code,
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            to: $this->approver->email,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'requests.mail.request',
            with: [
                'url' => route('approval.show', $this->approval),
            ]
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
