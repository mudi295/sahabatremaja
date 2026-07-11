<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class Program extends Model
{
    protected $fillable = [
        'title', 'slug', 'thumbnail', 'cover_image', 'description', 'overview',
        'location', 'event_date', 'recruit_opens_at', 'recruit_closes_at',
        'quota', 'pic_name', 'pic_contact', 'recruitment_manual_open', 'status',
    ];

    protected $casts = [
        'event_date' => 'date',
        'recruit_opens_at' => 'date',
        'recruit_closes_at' => 'date',
        'quota' => 'integer',
        'recruitment_manual_open' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Program $program) {
            if (blank($program->slug) && filled($program->title)) {
                $program->slug = Str::slug($program->title);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function roles(): HasMany
    {
        return $this->hasMany(ProgramRole::class);
    }

    public function timelines(): HasMany
    {
        return $this->hasMany(ProgramTimeline::class)->orderBy('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(ProgramFaq::class)->orderBy('sort_order');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(VolunteerApplication::class);
    }

    public function isRecruiting(): bool
    {
        if ($this->recruitment_manual_open !== null) {
            return $this->recruitment_manual_open;
        }

        if ($this->status !== 'recruiting') {
            return false;
        }

        $today = Carbon::today();

        if ($this->recruit_opens_at && $today->lt($this->recruit_opens_at)) {
            return false;
        }
        if ($this->recruit_closes_at && $today->gt($this->recruit_closes_at)) {
            return false;
        }
        if ($this->quota > 0 && $this->acceptedCount() >= $this->quota) {
            return false;
        }

        return true;
    }

    public function acceptedCount(): int
    {
        return $this->applications()
            ->whereIn('status', ['accepted', 'onboarding'])
            ->count();
    }

    public function quotaProgress(): int
    {
        if ($this->quota <= 0) {
            return 0;
        }
        return min(100, (int) round(($this->acceptedCount() / $this->quota) * 100));
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'coming_soon' => 'Coming Soon',
            'recruiting' => 'Rekrutmen Dibuka',
            'running' => 'Sedang Berjalan',
            'completed' => 'Selesai',
            default => ucfirst($this->status),
        };
    }

    public function scopeRecruiting($query)
    {
        return $query->where('status', 'recruiting');
    }

    public function scopePublished($query)
    {
        return $query->whereNotIn('status', ['draft']);
    }
}
