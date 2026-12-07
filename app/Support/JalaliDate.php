<?php

namespace App\Support;

use Hekmatinasser\Verta\Verta;

final class JalaliDate
{
    public static function toGregorian(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $date = str_replace('-', '/', trim(convert2english($value)));
        if (! preg_match('#^(\d{4})/(\d{1,2})/(\d{1,2})$#', $date, $parts)
            || ! Verta::isValidDate((int) $parts[1], (int) $parts[2], (int) $parts[3])) {
            return null;
        }

        return Verta::parse($date)->toCarbon()->toDateString();
    }

    public static function rangeError(mixed $from, mixed $to): ?string
    {
        $start = self::toGregorian($from);
        $end = self::toGregorian($to);
        if ((filled($from) && ! $start) || (filled($to) && ! $end)) {
            return 'تاریخ را به شکل ۱۴۰۵/۰۱/۰۱ وارد کنید.';
        }

        return $start && $end && $start > $end ? 'تاریخ پایان نباید قبل از تاریخ شروع باشد.' : null;
    }
}
