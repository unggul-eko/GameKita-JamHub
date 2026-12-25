<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opportunity extends Model
{
    protected $fillable = [
        'created_by', 'title', 'slug', 'category', 'source_type', 'participation_mode',
        'status', 'organizer', 'description', 'eligibility', 'format', 'location',
        'starts_at', 'ends_at', 'registration_deadline', 'registration_url',
        'source_name', 'source_url', 'source_identifier', 'verified', 'published_at', 'poster_image',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'registration_deadline' => 'datetime',
            'published_at' => 'datetime',
            'verified' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function participations(): HasMany
    {
        return $this->hasMany(OpportunityParticipation::class);
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'opportunity_teams')
            ->withPivot(['status', 'registered_by'])
            ->withTimestamps();
    }

    public function isPublished(): bool
    {
        return $this->status === 'published' && $this->verified;
    }
}
