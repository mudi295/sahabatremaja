<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramFaq extends Model
{
    protected $fillable = ['program_id', 'question', 'answer', 'sort_order'];

    protected $casts = ['sort_order' => 'integer'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
