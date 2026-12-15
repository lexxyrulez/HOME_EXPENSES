<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Household;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SharedHouseholdTest extends TestCase
{
    use RefreshDatabase;

    public function test_income_and_monthly_balance_are_shared_by_household(): void
    {
        $this->post('/register', [
            'name' => 'Alex',
            'email' => 'alex@example.com',
            'password' => 'correct-horse',
            'password_confirmation' => 'correct-horse',
            'household_name' => 'Home',
        ])->assertRedirect('/dashboard');

        $home = Household::firstOrFail();
        $this->post('/categories', ['type' => 'income', 'name' => 'Rent'])->assertRedirect('/categories');
        $this->get('/categories')->assertOk()->assertSee('Rent')->assertSee('Savings categories');
        $this->get('/transactions?type=income')->assertOk()->assertSee('Salary')->assertSee('Save income');
        foreach (['income' => 100000, 'expense' => 25000, 'saving' => 50000] as $type => $amount) {
            $this->post('/transactions', [
                'type' => $type,
                'member_id' => $type === 'income' ? auth()->id() : null,
                'amount' => $amount,
                'category_id' => $home->categories()->where('type', $type)->firstOrFail()->id,
                'occurred_on' => today()->toDateString(),
            ])->assertRedirect('/transactions?type='.$type);
        }

        $income = [
            'type' => 'income',
            'member_id' => auth()->id(),
            'amount' => 1000,
            'category_id' => $home->categories()->where('name', 'Salary')->firstOrFail()->id,
            'occurred_on' => today()->startOfMonth()->subDay()->toDateString(),
        ];
        $this->post('/transactions', $income)->assertRedirect('/transactions?type=income');
        $goal = $home->savingsGoals()->create(['name' => 'Trip', 'target_amount' => 5000]);
        $this->post('/transactions', $income + ['savings_goal_id' => $goal->id])->assertSessionHasErrors('savings_goal_id');
        $this->get('/dashboard')->assertOk()->assertSeeInOrder(['100,000', '25,000', '50,000', 'Remaining this month', '25,000']);
        $this->get('/transactions')->assertOk()->assertSee('All records');
        $this->get('/transactions?type=income')->assertSee('100,000')->assertDontSee('50,000');
    }

    public function test_a_second_account_can_join_the_same_household(): void
    {
        $this->post('/register', [
            'name' => 'Alex',
            'email' => 'alex@example.com',
            'password' => 'correct-horse',
            'password_confirmation' => 'correct-horse',
            'household_name' => 'Our Home',
        ])->assertRedirect('/dashboard');

        $household = Household::firstOrFail();
        $this->assertSame(14, $household->categories()->count());

        $this->post('/logout')->assertRedirect('/login');

        $this->post('/register', [
            'name' => 'Sam',
            'email' => 'sam@example.com',
            'password' => 'correct-horse',
            'password_confirmation' => 'correct-horse',
            'join_code' => strtolower($household->join_code),
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseCount('households', 1);
        $this->assertDatabaseHas('users', [
            'email' => 'sam@example.com',
            'household_id' => $household->id,
        ]);
        $this->get('/dashboard')->assertOk()->assertSee('Alex')->assertSee('Sam');
    }

    public function test_household_members_can_record_expenses_and_savings(): void
    {
        $household = Household::create(['name' => 'Our Home', 'join_code' => 'ABCD234567']);
        $user = User::create([
            'name' => 'Alex',
            'email' => 'alex@example.com',
            'password' => 'correct-horse',
            'household_id' => $household->id,
        ]);
        $expenseCategory = Category::create([
            'household_id' => $household->id,
            'name' => 'Food',
            'type' => 'expense',
        ]);
        $savingCategory = Category::create([
            'household_id' => $household->id,
            'name' => 'Emergency fund',
            'type' => 'saving',
        ]);

        $this->actingAs($user)->post('/transactions', [
            'type' => 'expense',
            'category_id' => $expenseCategory->id,
            'amount' => 25000,
            'description' => 'Market shopping',
            'occurred_on' => now()->toDateString(),
        ])->assertRedirect('/transactions?type=expense');

        $this->post('/transactions', [
            'type' => 'saving',
            'category_id' => $savingCategory->id,
            'amount' => 50000,
            'occurred_on' => now()->toDateString(),
        ])->assertRedirect('/transactions?type=saving');

        $this->assertDatabaseCount('transactions', 2);
        $this->get('/dashboard')->assertOk()->assertSee('25,000')->assertSee('50,000');
    }

    public function test_a_household_cannot_use_another_households_category(): void
    {
        $household = Household::create(['name' => 'Our Home', 'join_code' => 'ABCD234567']);
        $otherHousehold = Household::create(['name' => 'Another Home', 'join_code' => 'WXYZ234567']);
        $user = User::create([
            'name' => 'Alex',
            'email' => 'alex@example.com',
            'password' => 'correct-horse',
            'household_id' => $household->id,
        ]);
        $foreignCategory = Category::create([
            'household_id' => $otherHousehold->id,
            'name' => 'Private',
            'type' => 'expense',
        ]);

        $this->actingAs($user)->post('/transactions', [
            'type' => 'expense',
            'category_id' => $foreignCategory->id,
            'amount' => 1000,
            'occurred_on' => now()->toDateString(),
        ])->assertSessionHasErrors('category_id');

        $this->assertDatabaseCount('transactions', 0);
    }
}
