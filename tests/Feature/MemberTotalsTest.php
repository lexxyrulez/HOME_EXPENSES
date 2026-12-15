<?php

namespace Tests\Feature;

use App\Models\Household;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberTotalsTest extends TestCase
{
    use RefreshDatabase;

    private Household $household;

    private User $alex;

    private User $sam;

    protected function setUp(): void
    {
        parent::setUp();

        $this->household = Household::create(['name' => 'Our Home', 'join_code' => 'ABCD234567']);
        $this->alex = $this->createUser($this->household, 'Alex');
        $this->sam = $this->createUser($this->household, 'Sam');

        foreach (['income', 'expense', 'saving'] as $type) {
            $this->household->categories()->create(['name' => ucfirst($type), 'type' => $type]);
        }
    }

    public function test_income_can_be_recorded_for_another_member(): void
    {
        $this->actingAs($this->alex)->post('/transactions', $this->payload('income', $this->sam->id))
            ->assertRedirect('/transactions?type=income');

        $this->assertDatabaseHas('transactions', ['user_id' => $this->alex->id, 'member_id' => $this->sam->id]);
        $this->get('/transactions')->assertOk()->assertSee('added by Alex');
    }

    public function test_income_must_belong_to_a_person(): void
    {
        $this->actingAs($this->alex)->post('/transactions', $this->payload('income', null))
            ->assertSessionHasErrors(['member_id' => 'Choose who earned this income.']);

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_a_record_cannot_belong_to_someone_in_another_household(): void
    {
        $outsider = $this->createUser(Household::create(['name' => 'Other', 'join_code' => 'WXYZ234567']), 'Kim');

        $this->actingAs($this->alex)->post('/transactions', $this->payload('expense', $outsider->id))
            ->assertSessionHasErrors('member_id');

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_a_personal_expense_can_be_changed_to_a_family_expense(): void
    {
        $expense = $this->record('expense', 1000, $this->sam);

        $this->actingAs($this->alex)->put("/transactions/{$expense->id}", $this->payload('expense', null))
            ->assertRedirect('/transactions?type=expense');

        $this->assertNull($expense->refresh()->member_id);
    }

    public function test_dashboard_separates_personal_and_family_totals(): void
    {
        $this->record('income', 90000, $this->alex);
        $this->record('income', 60000, $this->sam);
        $this->record('expense', 5000, $this->alex);
        $this->record('expense', 8000, $this->sam);
        $this->record('expense', 30000, null);
        $this->record('income', 70000, $this->sam, today()->subMonths(2)->toDateString());

        $response = $this->actingAs($this->alex)->get('/dashboard')->assertOk()
            ->assertSeeInOrder(['90,000', 'Top contributor', '5,000', '60,000', '8,000', 'Top spender', 'Family (shared)', '30,000']);
        $this->assertSame([
            ['name' => 'Alex', 'income' => 90000.0, 'expense' => 5000.0, 'saving' => 0.0, 'isFamily' => false],
            ['name' => 'Sam', 'income' => 60000.0, 'expense' => 8000.0, 'saving' => 0.0, 'isFamily' => false],
            ['name' => 'Family (shared)', 'income' => 0.0, 'expense' => 30000.0, 'saving' => 0.0, 'isFamily' => true],
        ], $response->viewData('memberTotals'));

        $allTime = $this->get('/dashboard?period=all')->assertOk()->viewData('memberTotals');
        $this->assertSame(130000.0, $allTime[1]['income']);
    }

    private function createUser(Household $household, string $name): User
    {
        return User::create([
            'name' => $name,
            'email' => strtolower($name).'@example.com',
            'password' => 'correct-horse',
            'household_id' => $household->id,
        ]);
    }

    private function record(string $type, int $amount, ?User $member, ?string $date = null): Transaction
    {
        return $this->household->transactions()->create([
            ...$this->payload($type, $member?->id),
            'user_id' => $this->alex->id,
            'amount' => $amount,
            'occurred_on' => $date ?? today()->toDateString(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(string $type, ?int $memberId): array
    {
        return [
            'type' => $type,
            'member_id' => $memberId,
            'category_id' => $this->household->categories()->where('type', $type)->firstOrFail()->id,
            'amount' => 1000,
            'occurred_on' => today()->toDateString(),
        ];
    }
}
