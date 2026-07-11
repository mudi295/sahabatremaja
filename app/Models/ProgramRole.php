<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramRole extends Model
{
    protected $fillable = ['program_id', 'title', 'jobdesk', 'requirements', 'quota'];

    protected $casts = ['quota' => 'integer'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(VolunteerApplication::class);
    }
}
