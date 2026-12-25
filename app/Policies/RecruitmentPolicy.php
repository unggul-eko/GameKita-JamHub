<?php

namespace App\Policies;

use App\Models\Recruitment;
use App\Models\User;

class RecruitmentPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function manage(User $user, Recruitment $recruitment): bool
    {
        return $recruitment->team->captain_id === $user->id;
    }
}
