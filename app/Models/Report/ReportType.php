<?php

namespace App\Models\Report;

enum ReportType: string
{
    case GOQI = "goqi";
    case EYECSITE = "eyescite";
    case LDAR = "ldar";
}
