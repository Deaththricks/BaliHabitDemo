<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mission extends Model
{
    protected $table = 'missions';

    protected $primaryKey = 'mission_id';

    protected $fillable = [
    'story_id',
    'mission_text',
    'illustration',
    'answer',
    'order_number',
];

    protected function casts(): array
    {
        return [
            'answer' => 'boolean',
            'order_number' => 'integer',
        ];
    }

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class, 'story_id', 'story_id');
    }
}
