<?php

namespace App\Support;

use Carbon\CarbonImmutable;

class SeasonalTheme
{
    /**
     * Get the theme for today, or null when the normal look applies.
     *
     * @return array{key: string, greeting: string, translation: string, main: string, accent: string, page: string, icons: list<string>, logo: string, snow?: bool}|null
     */
    public static function current(): ?array
    {
        $today = CarbonImmutable::today();

        foreach (config('themes') as $key => $theme) {
            if (self::includes($theme, $today)) {
                return ['key' => $key, ...$theme];
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $theme
     */
    private static function includes(array $theme, CarbonImmutable $today): bool
    {
        if ($theme['easter'] ?? false) {
            $easter = self::easterSunday($today->year);

            return $today->betweenIncluded($easter->subDays(2), $easter->addDay());
        }

        if (isset($theme['starts'])) {
            foreach ($theme['starts'] as $start) {
                $firstDay = CarbonImmutable::parse($start);

                if ($today->betweenIncluded($firstDay, $firstDay->addDays($theme['days'] - 1))) {
                    return true;
                }
            }

            return false;
        }

        $monthDay = $today->format('m-d');
        $hasStarted = $monthDay >= $theme['from'];
        $hasNotEnded = $monthDay <= $theme['to'];

        return $theme['from'] <= $theme['to'] ? $hasStarted && $hasNotEnded : $hasStarted || $hasNotEnded;
    }

    /**
     * Calculate Easter with the Gregorian computus, as PHP's calendar extension may be missing on the server.
     */
    private static function easterSunday(int $year): CarbonImmutable
    {
        $century = intdiv($year, 100);
        $goldenNumber = $year % 19;
        $epact = (19 * $goldenNumber + $century - intdiv($century, 4) - intdiv($century - intdiv($century + 8, 25) + 1, 3) + 15) % 30;
        $weekday = (32 + 2 * ($century % 4) + 2 * intdiv($year % 100, 4) - $epact - ($year % 4)) % 7;
        $correction = intdiv($goldenNumber + 11 * $epact + 22 * $weekday, 451);
        $days = $epact + $weekday - 7 * $correction + 114;

        return CarbonImmutable::create($year, intdiv($days, 31), $days % 31 + 1);
    }
}
