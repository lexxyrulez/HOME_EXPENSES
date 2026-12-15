<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Household;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditAndDeleteTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Category $food;

    private Category $emergency;

    private SavingsGoal $goal;

    private Transaction $saving;

    protected function setUp(): void
    {
        parent::setUp();

        $household = Household::create(['name' => 'Our Home', 'join_code' => 'ABCD234567']);
        $this->user = $this->createUser($household, 'alex@example.com');
        $this->food = $household->categories()->create(['name' => 'Food', 'type' => 'expense']);
        $this->emergency = $household->categories()->create(['name' => 'Emergency', 'type' => 'saving']);
        $this->goal = $household->savingsGoals()->create([
            'name' => 'Trip',
            'target_amount' => 5000,
            'target_date' => today()->subMonth()->toDateString(),
        ]);
        $this->saving = $household->transactions()->create([
            'user_id' => $this->user->id,
            'category_id' => $this->emergency->id,
            'savings_goal_id' => $this->goal->id,
            'type' => 'saving',
            'amount' => 1000,
            'occurred_on' => today()->toDateString(),
        ]);
    }

    public function test_a_record_can_be_corrected_and_keeps_its_goal(): void
    {
        $this->actingAs($this->user)->get("/transactions/{$this->saving->id}/edit")
            ->assertOk()->assertSee('value="1000"', false)->assertSee('Emergency')->assertSee('Trip');

        $this->put("/transactions/{$this->saving->id}", [
            'type' => 'saving',
            'category_id' => $this->emergency->id,
            'savings_goal_id' => $this->goal->id,
            'amount' => 2500,
            'description' => 'Corrected',
            'occurred_on' => today()->toDateString(),
        ])->assertRedirect('/transactions?type=saving');

        $this->assertDatabaseHas('transactions', [
            'id' => $this->saving->id,
            'amount' => 2500,
            'description' => 'Corrected',
            'savings_goal_id' => $this->goal->id,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_changing_a_saving_to_an_expense_unlinks_its_goal(): void
    {
        $this->actingAs($this->user)->get("/transactions/{$this->saving->id}/edit?type=expense")
            ->assertOk()->assertSee('Food')->assertDontSee('Emergency');

        $this->put("/transactions/{$this->saving->id}", [
            'type' => 'expense',
            'category_id' => $this->food->id,
            'amount' => 1000,
            'occurred_on' => today()->toDateString(),
        ])->assertRedirect('/transactions?type=expense');

        $this->assertDatabaseHas('transactions', [
            'id' => $this->saving->id,
            'type' => 'expense',
            'category_id' => $this->food->id,
            'savings_goal_id' => null,
        ]);
    }

    public function test_a_record_cannot_be_moved_to_a_category_of_another_type(): void
    {
        $this->actingAs($this->user)->put("/transactions/{$this->saving->id}", [
            'type' => 'saving',
            'category_id' => $this->food->id,
            'amount' => 1000,
            'occurred_on' => today()->toDateString(),
        ])->assertSessionHasErrors('category_id');

        $this->assertDatabaseHas('transactions', ['id' => $this->saving->id, 'category_id' => $this->emergency->id]);
    }

    public function test_a_category_can_be_renamed_but_not_to_an_existing_name(): void
    {
        $this->user->household->categories()->create(['name' => 'Housing', 'type' => 'expense']);
        $url = "/categories/{$this->food->id}";

        $this->actingAs($this->user)->get("{$url}/edit")->assertOk()->assertSee('Food');
        $this->put($url, ['name' => 'Housing'])->assertSessionHasErrors('name');
        $this->put($url, ['name' => 'Food'])->assertSessionHasNoErrors();
        $this->put($url, ['name' => 'Groceries'])->assertRedirect('/categories');

        $this->assertDatabaseHas('categories', ['id' => $this->food->id, 'name' => 'Groceries']);
    }

    public function test_only_a_category_without_records_can_be_deleted(): void
    {
        $this->actingAs($this->user)->delete("/categories/{$this->emergency->id}")
            ->assertRedirect('/categories')->assertSessionHasErrors('category');
        $this->delete("/categories/{$this->food->id}")
            ->assertRedirect('/categories')->assertSessionHasNoErrors();

        $this->assertModelExists($this->emergency);
        $this->assertModelExists($this->saving);
        $this->assertModelMissing($this->food);
    }

    public function test_a_goal_with_a_past_target_date_can_be_corrected(): void
    {
        $this->actingAs($this->user)->get("/savings-goals/{$this->goal->id}/edit")->assertOk()->assertSee('Trip');

        $this->put("/savings-goals/{$this->goal->id}", [
            'name' => 'Family trip',
            'target_amount' => 9000,
            'target_date' => $this->goal->target_date->toDateString(),
        ])->assertRedirect('/savings-goals');

        $this->assertDatabaseHas('savings_goals', [
            'id' => $this->goal->id,
            'name' => 'Family trip',
            'target_amount' => 9000,
        ]);
    }

    public function test_deleting_a_goal_keeps_its_savings_records(): void
    {
        $this->actingAs($this->user)->delete("/savings-goals/{$this->goal->id}")->assertRedirect('/savings-goals');

        $this->assertModelMissing($this->goal);
        $this->assertDatabaseHas('transactions', ['id' => $this->saving->id, 'savings_goal_id' => null]);
    }

    public function test_another_household_cannot_edit_or_delete_data(): void
    {
        $otherHousehold = Household::create(['name' => 'Another Home', 'join_code' => 'WXYZ234567']);
        $this->actingAs($this->createUser($otherHousehold, 'sam@example.com'));

        foreach ([
            "/transactions/{$this->saving->id}",
            "/categories/{$this->food->id}",
            "/savings-goals/{$this->goal->id}",
        ] as $url) {
            $this->get("{$url}/edit")->assertNotFound();
            $this->put($url, ['name' => 'Changed'])->assertNotFound();
            $this->delete($url)->assertNotFound();
        }

        $this->assertModelExists($this->saving);
        $this->assertDatabaseHas('categories', ['id' => $this->food->id, 'name' => 'Food']);
        $this->assertDatabaseHas('savings_goals', ['id' => $this->goal->id, 'name' => 'Trip']);
    }

    private function createUser(Household $household, string $email): User
    {
        return User::create([
            'name' => 'Member',
            'email' => $email,
            'password' => 'correct-horse',
            'household_id' => $household->id,
        ]);
    }
}
