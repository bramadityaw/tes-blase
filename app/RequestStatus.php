<?php

namespace App;

enum RequestStatus: string
{
    use DatabaseEnum;
    case Draft = 'draft';
    case Sent = 'sent';
    case Approved = 'approved';
    case Rejected = 'rejected';
}
