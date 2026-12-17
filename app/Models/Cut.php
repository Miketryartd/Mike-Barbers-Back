<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
#[Fillable(['user_id', 'cut_name', 'description', 'price', 'sale'])]
class Cut extends Model
{
    //
    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
    #[Scope]
    protected function filtered_search(Builder $query, array $filters): void {
        $query->when($filters['search'] ?? null , fn($q, $search) =>
        $q->where('cut_name', "like", "%{$search}%"))
        ->when($filters['cut_id'] ?? null, fn ($q, $cut_id) =>
        $q->findOrFail('id', $cut_id));
    }

    
}
