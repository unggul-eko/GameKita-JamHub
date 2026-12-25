<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use App\Models\OpportunityParticipation;
use App\Models\Recruitment;
use App\Models\Team;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'memberCount' => User::where('role', 'member')->count(),
            'adminCount' => User::where('role', 'admin')->count(),
            'teamCount' => Team::count(),
            'opportunityCount' => Opportunity::count(),
            'publishedOpportunityCount' => Opportunity::where('status', 'published')->count(),
            'pendingParticipationCount' => OpportunityParticipation::where('status', 'pending')->count(),
            'openRecruitmentCount' => Recruitment::where('status', 'open')->count(),
            'pendingSyncCount' => Opportunity::where('status', 'pending_verification')->count(),
        ]);
    }
}
