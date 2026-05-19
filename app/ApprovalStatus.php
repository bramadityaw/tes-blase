<?php

namespace App;

enum ApprovalStatus : string
{
    use DatabaseEnum;

    case Waiting  = 'waiting';
    case Notified = 'notified';
    case Approved = 'approved';
    case Rejected = 'rejected';
}
