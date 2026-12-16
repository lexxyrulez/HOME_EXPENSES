<?php

namespace Tests\Feature;

use App\Models\Household;
use App\Models\User;
use App\Support\SeasonalTheme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SeasonalThemeTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('themeDates')]
    public function test_theme_follows_the_date(string $date, ?string $expectedTheme): void
    {
        $this->travelTo($date);

        $this->assertSame($expectedTheme, SeasonalTheme::current()['key'] ?? null);
    }

    /**
     * @return array<int, array{string, string|null}>
     */
    public static function themeDates(): array
    {
        return [
            ['2026-12-06 23:59:59', null],
            ['2026-12-07 00:00:00', 'independence-day'],
            ['2026-12-09 23:59:59', 'independence-day'],
            ['2026-12-10 00:00:00', 'christmas'],
            ['2026-12-26 23:59:59', 'christmas'],
            ['2026-12-27 00:00:00', 'new-year'],
            ['2027-01-06 23:59:59', 'new-year'],
            ['2027-01-07 00:00:00', null],
            ['2027-02-14 12:00:00', 'valentines'],
            ['2027-03-08 12:00:00', null],
            ['2027-03-09 12:00:00', 'eid-al-fitr'],
            ['2027-03-12 23:59:59', 'eid-al-fitr'],
            ['2027-03-13 00:00:00', null],
            ['2027-03-25 12:00:00', null],
            ['2027-03-26 00:00:00', 'easter'],
            ['2027-03-29 23:59:59', 'easter'],
            ['2027-03-30 00:00:00', null],
            ['2028-04-16 12:00:00', 'easter'],
            ['2029-04-01 12:00:00', 'easter'],
            ['2029-02-14 12:00:00', 'eid-al-fitr'],
            ['2027-04-26 12:00:00', 'union-day'],
            ['2027-05-16 12:00:00', 'eid-al-adha'],
            ['2027-07-07 12:00:00', 'saba-saba'],
            ['2027-08-08 12:00:00', 'nane-nane'],
            ['2027-10-01 12:00:00', null],
        ];
    }

    public function test_every_theme_displays_on_the_dashboard(): void
    {
        $household = Household::create(['name' => 'Home', 'join_code' => 'ABCD123456']);
        $user = User::factory()->create();
        $user->forceFill(['household_id' => $household->id])->save();
        $displayed = [];

        foreach (array_filter(array_column(self::themeDates(), 0)) as $date) {
            $this->travelTo($date);

            if ($theme = SeasonalTheme::current()) {
                $this->actingAs($user)->get('/dashboard')
                    ->assertOk()
                    ->assertSee('data-season="'.$theme['key'].'"', false)
                    ->assertSee($theme['greeting']);
                $displayed[$theme['key']] = true;
            }
        }

        $this->assertCount(count(config('themes')), $displayed);
    }

    public function test_snow_falls_only_at_christmas_and_the_normal_look_returns(): void
    {
        $this->travelTo('2026-12-16');
        $this->get('/login')->assertOk()->assertSee('data-season="christmas"', false)->assertSee('class="snow"', false);

        $this->travelTo('2027-01-03');
        $this->get('/login')->assertOk()->assertSee('data-season="new-year"', false)->assertDontSee('class="snow"', false);

        $this->travelTo('2027-10-01');
        $this->get('/login')->assertOk()->assertDontSee('data-season', false)->assertSee('content="#183c35"', false);
    }
}
