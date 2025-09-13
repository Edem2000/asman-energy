<?php

namespace App\Models\Report;

enum ReportState: string
{
    case Submitted = "submitted";
    case Approved = "approved";
    case Rejected = "rejected";
    case Archived = "archived";
    case Deleted = "deleted";
}
