<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VolunteerApplication extends Model
{
    protected $fillable = [
        'program_id', 'program_role_id', 'name', 'email', 'phone', 'city',
        'skills', 'motivation', 'status', 'interviewed_at', 'admin_notes',
    ];

    protected $casts = ['interviewed_at' => 'datetime'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(ProgramRole::class, 'program_role_id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'reviewing' => 'Ditinjau',
            'interview' => 'Interview',
            'accepted' => 'Diterima',
            'onboarding' => 'Onboarding',
            'rejected' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }
}
