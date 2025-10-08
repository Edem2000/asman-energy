<?php

namespace App\Models\Unit;

enum UnitState: string
{
    case Active = "active";
    case Deleted = "deleted";
}
