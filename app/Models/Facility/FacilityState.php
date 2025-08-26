<?php

namespace App\Models\Facility;

enum FacilityState: string
{
    case Active = "active";
    case Deleted = "deleted";
}
