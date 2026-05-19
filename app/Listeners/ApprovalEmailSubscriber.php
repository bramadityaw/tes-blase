<?php

namespace App\Listeners;

use App\Events\RequestApproved;
use App\Events\RequestRejected;
use App\Mail\RequestApproved as MailRequestApproved;
use App\Mail\RequestRejected as MailRequestRejected;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Mail;

class ApprovalEmailSubscriber
{
    /**
     * Create the subscriber.
     */
    public function __construct()
    {
        //
    }

    public function sendApprovedEmail(RequestApproved $event)
    {
        $requester = $event->request->requester->into();

        Mail::to($requester)->send(new MailRequestApproved($event->approval));
    }

    public function sendRejectedEmail(RequestRejected $event)
    {
        $requester = $event->request->requester;

        Mail::to($requester)->send(new MailRequestRejected($event->approval));
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @return array<string, string>
     */
    public function subscribe(Dispatcher $events): array
    {
        return [
            RequestApproved::class => 'sendApprovedEmail',
            RequestRejected::class => 'sendRejectedEmail',
        ];
    }
}
