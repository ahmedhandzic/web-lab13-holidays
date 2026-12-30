<?php
namespace Tests;

use App\Holiday;
use PHPUnit\Framework\TestCase;

class HolidayTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = [['date' => '2027-03-01', 'localName' => 'Dan nezavisnosti',
                 'name' => 'Independence Day', 'countryCode' => 'BA', 'global' => false]];

        $this->assertSame([
            'country' => 'Bosnia and Herzegovina',
            'year' => 2027,
            'count' => 1,
            'holidays' => [[
                'date' => '2027-03-01', 'day' => 'Monday',
                'name' => 'Independence Day', 'localName' => 'Dan nezavisnosti',
            ]],
        ], Holiday::summarize('Bosnia and Herzegovina', 2027, $raw));
    }

    public function test_summarize_works_with_an_empty_answer(): void
    {
        $result = Holiday::summarize('Croatia', 2027, []);
        $this->assertSame(5, $result['count']);
        $this->assertSame([], $result['holidays']);
    }

    public function test_summarize_uses_the_english_name_when_local_name_is_missing(): void
    {
        $result = Holiday::summarize('Croatia', 2027, [['date' => '2027-01-01', 'name' => 'New Year']]);
        $this->assertSame('New Year', $result['holidays'][0]['localName']);
    }

    public function test_year_must_be_in_range(): void
    {
        $this->assertTrue(Holiday::isValidYear(2027));
        $this->assertFalse(Holiday::isValidYear(1999));
    }
}
