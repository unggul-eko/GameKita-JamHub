<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DevelopmentRole extends Model
{
    protected $fillable = ['name', 'slug'];

    public function memberships(): HasMany
    {
        return $this->hasMany(TeamMembership::class);
    }

    public function recruitments(): HasMany
    {
        return $this->hasMany(Recruitment::class);
    }
}
