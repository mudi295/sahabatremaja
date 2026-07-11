<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramTimeline extends Model
{
    protected $fillable = ['program_id', 'phase', 'description', 'starts_at', 'ends_at', 'sort_order'];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at' => 'date',
        'sort_order' => 'integer',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
