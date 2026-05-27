<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Todo extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'body',
        'is_done',
        'user_id',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    protected function casts(): array
    {
        return [
            'is_done' => 'boolean',
        ];
    }
}
