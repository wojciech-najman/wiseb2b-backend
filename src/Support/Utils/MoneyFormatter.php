<?php

declare(strict_types=1);

namespace App\Support\Utils;

use Money\Currencies\ISOCurrencies;
use Money\Formatter\DecimalMoneyFormatter;
use Money\Money;

class MoneyFormatter
{
    public static function format(Money $money): string
    {
        $moneyFormatter = new DecimalMoneyFormatter(new ISOCurrencies());

       return $moneyFormatter->format($money);
    }
}
