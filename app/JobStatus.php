<?php

namespace App;

enum JobStatus: string
{
    case Draft = 'draft';
    case IntakePending = 'intake_pending';
    case Confirmed = 'confirmed';
    case InProgress = 'in_progress';
    case Completed = 'completed';
}
