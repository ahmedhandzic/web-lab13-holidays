<?php
namespace App;

/** Pure functions: no network, easy to test. */
class Holiday
{
    public const COUNTRIES = [
        'BA' => 'Bosnia and Herzegovina',
        'HR' => 'Croatia',
        'RS' => 'Serbia',
        'SI' => 'Slovenia',
        'DE' => 'Germany',
        'AT' => 'Austria',
    ];

    public static function isValidYear(int $year): bool
    {
        return $year >= 2000 && $year <= 2050;
    }

    /** The raw API answer -> only what the page needs. */
    public static function summarize(string $country, int $year, array $raw): array
    {
        $holidays = [];
        foreach ($raw as $item) {
            if (!isset($item['date'], $item['name'])) {
                continue;
            }
            $holidays[] = [
                'date'      => $item['date'],
                'day'       => date('l', strtotime($item['date'])),
                'name'      => $item['name'],
                'localName' => $item['localName'] ?? $item['name'],
            ];
        }
        return [
            'country'  => $country,
            'year'     => $year,
            'count'    => count($holidays),
            'holidays' => $holidays,
        ];
    }
}
