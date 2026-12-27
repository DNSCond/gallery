<?php function mkdatetime(int $hour, int $minute = 0, int $second = 0, int $month = 0, int $day = 1, int $year = 2024): float
{
    [$yearNumber, $monthNumber, $dayNumber, $hourNumber, $minuteNumber, $secondNumber,
        $millisecondNumber] = [$year, $month, $day, $hour, $minute, $second, 0];
    $datetimeMS = DateInternals_TimeClip(DateInternals_MakeDate(
        DateInternals_MakeDay($yearNumber, $monthNumber, $dayNumber),
        DateInternals_MakeTime($hourNumber, $minuteNumber, $secondNumber, $millisecondNumber)));
    return floor($datetimeMS / 1000);
}

const MillisecondsPerDay = 86400000;
const MillisecondsPerHour = 3600000;
const MillisecondsPerSecond = 1000;
const MillisecondsPerMinute = 60000;
const SecondsPerMinute = 60;
const MinutesPerHour = 60;
const HoursPerDay = 24;

function DateInternals_Day(float $tv): float
{
    return floor($tv / MillisecondsPerDay);
}

function DateInternals_DayFromYear(float $y): float
{
    $numberYears1 = $y - 1970;
    $numberYears4 = floor(($y - 1969) / 4);
    $numberYears100 = floor(($y - 1901) / 100);
    $numberYears400 = floor(($y - 1601) / 400);
    return 365 * $numberYears1 + $numberYears4 - $numberYears100 + $numberYears400;
}

function DateInternals_TimeFromYear(float $y): float
{
    return MillisecondsPerDay * DateInternals_DayFromYear($y);
}

function DateInternals_YearFromTime(float $tv): float
{ /* Approximate year, assuming 365.2425 days per year */
    $y = floor(1970 + $tv / (365.2425 * MillisecondsPerDay));
    /* Move backwards if we overshot */
    while (DateInternals_TimeFromYear($y) > $tv) {
        $y--;
    } /* Move forwards until the next year exceeds tv */
    while (DateInternals_TimeFromYear($y + 1) <= $tv) {
        $y++;
    }
    return $y;
}

function DateInternals_DayWithinYear(float $tv): float
{
    return DateInternals_Day($tv) - DateInternals_DayFromYear(DateInternals_YearFromTime($tv));
}

function DateInternals_IsLeapYear(float $y): bool
{
    return ($y % 4 == 0) && (($y % 100 != 0) || ($y % 400 == 0));
}

function DateInternals_MonthFromTime(float $tv): float
{
    $y = DateInternals_YearFromTime($tv);
    $leapYearOffset = +DateInternals_IsLeapYear($y);
    $dayWithinYear = DateInternals_DayWithinYear($tv);
    if ($dayWithinYear < 31) return 0;
    if ($dayWithinYear < 59 + $leapYearOffset) return 1;
    if ($dayWithinYear < 90 + $leapYearOffset) return 2;
    if ($dayWithinYear < 120 + $leapYearOffset) return 3;
    if ($dayWithinYear < 151 + $leapYearOffset) return 4;
    if ($dayWithinYear < 181 + $leapYearOffset) return 5;
    if ($dayWithinYear < 212 + $leapYearOffset) return 6;
    if ($dayWithinYear < 243 + $leapYearOffset) return 7;
    if ($dayWithinYear < 273 + $leapYearOffset) return 8;
    if ($dayWithinYear < 304 + $leapYearOffset) return 9;
    if ($dayWithinYear < 334 + $leapYearOffset) return 10;
    return 11;
}

function DateInternals_HourFromTime(float $tv): float
{
    return DateInternals_Modulo(
        floor($tv / MillisecondsPerHour),
        HoursPerDay
    );
}

function DateInternals_WeekDay(float $tv): float
{
    return DateInternals_Modulo(
        DateInternals_Day($tv) + 4,
        7
    );
}

function DateInternals_TimeWithinDay(float $tv): float
{
    return DateInternals_Modulo(
        $tv,
        MillisecondsPerDay
    );
}

function DateInternals_DateFromTime(float $tv): float
{
    $y = DateInternals_YearFromTime($tv);
    $leapYearOffset = DateInternals_IsLeapYear($y) ? 1 : 0;
    $dayWithinYear = DateInternals_DayWithinYear($tv);
    $month = DateInternals_MonthFromTime($tv);
    return match ((int)$month) {
        0 => $dayWithinYear + 1,
        1 => $dayWithinYear - 30,
        2 => $dayWithinYear - 58 - $leapYearOffset,
        3 => $dayWithinYear - 89 - $leapYearOffset,
        4 => $dayWithinYear - 119 - $leapYearOffset,
        5 => $dayWithinYear - 150 - $leapYearOffset,
        6 => $dayWithinYear - 180 - $leapYearOffset,
        7 => $dayWithinYear - 211 - $leapYearOffset,
        8 => $dayWithinYear - 242 - $leapYearOffset,
        9 => $dayWithinYear - 272 - $leapYearOffset,
        10 => $dayWithinYear - 303 - $leapYearOffset,
        11 => $dayWithinYear - 333 - $leapYearOffset,
        default => throw new LogicException('Invalid month')
    };
}

function DateInternals_Modulo(float $x, float $y): float
{
    $remainder = fmod($x, $y);

    return $remainder < 0 ? $remainder + $y : ($remainder == 0 ? 0.0 : $remainder);
}

function DateInternals_MinuteFromTime(float $tv): float
{
    return DateInternals_Modulo(floor($tv / MillisecondsPerMinute), MinutesPerHour);
}

function DateInternals_SecondFromTime(float $tv): float
{
    return DateInternals_Modulo(floor($tv / MillisecondsPerSecond), SecondsPerMinute);
}

function DateInternals_MillisecondFromTime(float $tv): float
{
    return DateInternals_Modulo($tv, MillisecondsPerSecond);
}

function DateInternals_ToIntegerOrInfinity(float $number): float
{
    if (is_nan($number) || $number == 0.0) {
        return 0.0;
    }

    if (is_infinite($number)) {
        return $number;
    }

    return $number < 0 ? ceil($number) : floor($number);
}

function DateInternals_MakeTime(float $hour, float $minute, float $second, float $millisecond): float
{
    if (!is_finite($hour) ||
        !is_finite($minute) ||
        !is_finite($second) ||
        !is_finite($millisecond)) {
        return NAN;
    }

    $hourMV = DateInternals_ToIntegerOrInfinity($hour);
    $minuteMV = DateInternals_ToIntegerOrInfinity($minute);
    $secondMV = DateInternals_ToIntegerOrInfinity($second);
    $millisecondMV = DateInternals_ToIntegerOrInfinity($millisecond);

    return ((($hourMV * MillisecondsPerHour) + ($minuteMV * MillisecondsPerMinute)) + ($secondMV * MillisecondsPerSecond)) + $millisecondMV;
}

function DateInternals_MakeDay(float $year, float $month, float $day): float
{
    if (!is_finite($year) || !is_finite($month) || !is_finite($day)) {
        return NAN;
    }

    $yearMV = DateInternals_ToIntegerOrInfinity($year);
    $monthMV = DateInternals_ToIntegerOrInfinity($month);
    $dayMV = DateInternals_ToIntegerOrInfinity($day);

    $balancedYear = $yearMV + floor($monthMV / 12);

    if (!is_finite($balancedYear)) {
        return NAN;
    }

    $balancedMonthMV = DateInternals_Modulo($monthMV, 12);

    // Days preceding each month in a non-leap year.
    $monthOffsets = [
        0,   // January
        31,  // February
        59,  // March
        90,  // April
        120, // May
        151, // June
        181, // July
        212, // August
        243, // September
        273, // October
        304, // November
        334  // December
    ];

    $monthIndex = (int)$balancedMonthMV;
    $offset = $monthOffsets[$monthIndex];

    if ($balancedMonthMV >= 2 && DateInternals_IsLeapYear($balancedYear)) {
        $offset++;
    }

    $tv = DateInternals_TimeFromYear($balancedYear) + ($offset * MillisecondsPerDay);

    // Step 8 requires a finite ECMAScript time value.
    if (!is_finite($tv) || abs($tv) > 8.64e15) {
        return NAN;
    }

    if (DateInternals_YearFromTime($tv) != $balancedYear ||
        DateInternals_MonthFromTime($tv) != $balancedMonthMV ||
        DateInternals_DateFromTime($tv) != 1
    ) {
        return NAN;
    }

    return (DateInternals_Day($tv) + $dayMV) - 1.0;
}

function DateInternals_MakeDate(float $day, float $time): float
{
    if (!is_finite($day) || !is_finite($time)) {
        return NAN;
    }

    $tv = ($day * MillisecondsPerDay) + $time;

    if (!is_finite($tv)) {
        return NAN;
    }

    return $tv;
}

function DateInternals_MakeFullYear(float $year): float
{
    if (!is_finite($year)) {
        return NAN;
    }

    $truncated = DateInternals_ToIntegerOrInfinity($year);

    if ($truncated >= 0 && $truncated <= 99) {
        return 1900.0 + $truncated;
    }

    return $truncated;
}
const MaxTimeValue = 8.64e15;

function DateInternals_TimeClip(float $time): float
{
    if (!is_finite($time)) {
        return NAN;
    }

    if (abs($time) > MaxTimeValue) {
        return NAN;
    }

    return DateInternals_ToIntegerOrInfinity($time);
}
