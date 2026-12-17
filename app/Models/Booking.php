<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
#[Fillable(['user_id', 'cut_id', 'status', 'total'])]
class Booking extends Model
{
    //
    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
    public function cut(): BelongsTo{
        return $this->belongsTo(Cut::class);
    }

    #[Scope]
    protected function filtered_search(Builder $query, array $filters): void {
        $query->when($filters['user_id'] ?? null, fn ($q, $user_id) =>
        $q->findOrFail('user_id', $user_id))
        ->when($filters['cut_id'] ?? null, fn($q, $cut_id) => 
        $q->findOrFail('cut_id', $cut_id));
    }
}
