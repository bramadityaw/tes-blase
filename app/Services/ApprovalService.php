<?php

namespace App\Services;

use App\ApprovalStatus;
use App\Events\RequestApproved;
use App\Events\RequestRejected;
use App\Exceptions\UnreachableException;
use App\Models\Approval;
use App\Models\Request;
use App\RequestStatus;

class ApprovalService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Store approval in database
     */
    public function store(Request $request)
    {
        $approval = new Approval();
        $approval->status = ApprovalStatus::Waiting;
        $approval->approver_id = $request->current_approver_id;
        $approval->request_id = $request->id;
        $approval->save();
        return $approval;
    }

    public function act(Approval $approval, string $action, string|null $comment): Approval
    {
        return match ($action) {
            'approve' => $this->approve($approval, (string)$comment),
            'reject' => $this->reject($approval, (string)$comment),
            default => throw new UnreachableException($action),
        };
    }

    /**
     * Approve the request
     */
    protected function approve(Approval $approval, string $comment): Approval
    {
        $approval->status = ApprovalStatus::Approved;
        $approval->comment = $comment;
        $approval->approved_at = now();
        $approval->request->status = RequestStatus::Approved;
        $approval->request->saveOrFail();
        $approval->saveOrFail();

        RequestApproved::dispatch($approval);

        return $approval;
    }

    /**
     * Reject the request
     */
    protected function reject(Approval $approval, string $comment): Approval
    {
        $approval->status = ApprovalStatus::Rejected;
        $approval->comment = $comment;
        $approval->rejected_at = now();
        $approval->request->status = RequestStatus::Rejected;
        $approval->request->saveOrFail();
        $approval->saveOrFail();

        RequestRejected::dispatch($approval);

        return $approval;
    }
}
