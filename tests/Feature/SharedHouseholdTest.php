<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Household;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SharedHouseholdTest extends TestCase
{
    use RefreshDatabase;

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
        $this->assertSame(11, $household->categories()->count());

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
