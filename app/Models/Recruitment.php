<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recruitment extends Model
{
    protected $fillable = ['team_id', 'development_role_id', 'slot_count', 'description', 'deadline', 'status'];

    protected function casts(): array
    {
        return ['deadline' => 'datetime'];
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function developmentRole(): BelongsTo
    {
        return $this->belongsTo(DevelopmentRole::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(RecruitmentApplication::class);
    }

    public function acceptedApplicationsCount(): int
    {
        return $this->applications()->where('status', 'accepted')->count();
    }

    public function availableSlots(): int
    {
        return max(0, $this->slot_count - $this->acceptedApplicationsCount());
    }
}
