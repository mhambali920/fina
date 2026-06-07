<?php

namespace App\Enums;

enum AiReviewStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Corrected = 'corrected';
    case Rejected = 'rejected';
}
