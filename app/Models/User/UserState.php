<?php

namespace App\Models\User;

enum UserState: string
{
    case Active = "active";
    case Deleted = "deleted";
}
