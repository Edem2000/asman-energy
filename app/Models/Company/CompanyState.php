<?php

namespace App\Models\Company;

enum CompanyState: string
{
    case Active = "active";
    case Deleted = "deleted";
}
