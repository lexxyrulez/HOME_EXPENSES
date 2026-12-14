<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class SavingsGoal extends Model
{
    protected $fillable = ['household_id', 'name', 'target_amount', 'target_date'];

    protected function casts(): array
    {
        return ['target_date' => 'date'];
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function savings(): HasMany
    {
        return $this->hasMany(Transaction::class)->where('type', 'saving');
    }
}
