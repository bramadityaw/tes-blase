<?php

namespace App\Services;

use App\Mail\ApproveRequest;
use App\Models\Approval;
use App\Models\Request;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function notifyApproval(Request $request, Approval $approval)
    {
        $approver = $request->currentApprover->into();
        Mail::to($approver)->send(new ApproveRequest(
            $request->requester->into(),
            $approver,
            $request,
            $approval,
        ));
        $approval->email_sent_at = now();
        $approval->saveOrFail();
    }
}
