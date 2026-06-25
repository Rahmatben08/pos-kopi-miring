<?php

namespace App\Enums;

enum SaleStatus: string
{
    case Recorded = 'recorded';
    case Paid = 'paid';
    case Cancelled = 'cancelled';
}
