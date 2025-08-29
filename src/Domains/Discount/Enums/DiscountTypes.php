<?php

declare(strict_types=1);

namespace App\Domains\Discount\Enums;

enum DiscountTypes: string
{
    case PERCENT = 'PERCENT';
    case NONE = 'NONE';
}
