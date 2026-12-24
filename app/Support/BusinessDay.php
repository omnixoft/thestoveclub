<?php

namespace App\Support;

use Carbon\Carbon;

/** One working day of the restaurant: 6 AM to 6 AM in Karachi, so a night's service stays in one report. */
class BusinessDay
{
    public const TZ = 'Asia/Karachi';

    public const STARTS_AT = 6;

    public static function today(): string
    {
        return Carbon::now(self::TZ)->subHours(self::STARTS_AT)->toDateString();
    }

    /** First and last moment (UTC, as stored) of the working days $from to $to. */
    public static function range(string $from, ?string $to = null): array
    {
        $start = fn (string $date) => Carbon::parse($date, self::TZ)->setTime(self::STARTS_AT, 0);

        return [$start($from)->utc(), $start($to ?? $from)->addDay()->subSecond()->utc()];
    }
}
