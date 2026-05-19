<?php

namespace App\Listeners;

use App\ApprovalStatus;
use App\Events\RequestSent;
use App\Services\ApprovalService;
use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendEmailToApprover
{
    /**
     * Create the event listener.
     */
    public function __construct(
        private ApprovalService $approval,
        private EmailService $email,
    ) {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(RequestSent $event): void
    {
        $request = $event->request;
        $approval = $this->approval->store($request);
        $this->email->notifyApproval($request, $approval);
        $approval->status = ApprovalStatus::Notified;
        $approval->saveOrFail();
    }
}
