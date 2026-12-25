<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventSyncController;
use App\Http\Controllers\Admin\OpportunityController as AdminOpportunityController;
use App\Http\Controllers\Admin\ParticipationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecruitmentController;
use App\Http\Controllers\TeamController;
use App\Models\Opportunity;
use App\Models\Recruitment;
use App\Models\Team;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'opportunityCount' => Opportunity::where('status', 'published')->count(),
        'teamCount' => Team::count(),
        'recruitmentCount' => Recruitment::where('status', 'open')->count(),
        'featuredOpportunity' => Opportunity::where('status', 'published')
            ->where('verified', true)
            ->latest('published_at')
            ->first(),
    ]);
})->name('home');
Route::get('/opportunities', [OpportunityController::class, 'index'])->name('opportunities.index');
Route::get('/opportunities/{opportunity:slug}', [OpportunityController::class, 'show'])->name('opportunities.show');
Route::get('/recruitments', [RecruitmentController::class, 'index'])->name('recruitments.index');
Route::get('/recruitments/{recruitment}', [RecruitmentController::class, 'show'])->name('recruitments.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ProfileController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::resource('teams', TeamController::class)->except(['destroy']);
    Route::post('/teams/{team}/transfer-captain', [TeamController::class, 'transfer'])->name('teams.transfer-captain');
    Route::put('/teams/{team}/members/{membership}/role', [TeamController::class, 'updateRole'])->name('teams.members.update-role');
    Route::delete('/teams/{team}/members/{membership}', [TeamController::class, 'removeMember'])->name('teams.members.remove');

    Route::post('/opportunities/{opportunity:slug}/register-team', [OpportunityController::class, 'registerTeam'])->name('opportunities.register-team');
    Route::post('/opportunities/{opportunity:slug}/register-individual', [OpportunityController::class, 'registerIndividual'])->name('opportunities.register-individual');
    Route::post('/opportunities/{opportunity:slug}/bookmark', [OpportunityController::class, 'toggleBookmark'])->name('opportunities.bookmark');
    Route::post('/opportunities/suggest', [OpportunityController::class, 'suggest'])->name('opportunities.suggest');

    Route::post('/recruitments/{recruitment}/apply', [RecruitmentController::class, 'apply'])->name('recruitments.apply');
    Route::post('/applications/{application}/accept', [RecruitmentController::class, 'accept'])->name('applications.accept');
    Route::post('/applications/{application}/reject', [RecruitmentController::class, 'reject'])->name('applications.reject');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('opportunities', AdminOpportunityController::class);
        Route::post('opportunities/{opportunity}/publish', [AdminOpportunityController::class, 'publish'])->name('opportunities.publish');
        Route::post('opportunities/{opportunity}/unpublish', [AdminOpportunityController::class, 'unpublish'])->name('opportunities.unpublish');
        Route::post('opportunities/{opportunity}/close', [AdminOpportunityController::class, 'close'])->name('opportunities.close');
        Route::post('opportunities/{opportunity}/archive', [AdminOpportunityController::class, 'archive'])->name('opportunities.archive');
        Route::get('participations', [ParticipationController::class, 'index'])->name('participations.index');
        Route::post('participations/{participation}/approve', [ParticipationController::class, 'approve'])->name('participations.approve');
        Route::post('participations/{participation}/reject', [ParticipationController::class, 'reject'])->name('participations.reject');
        Route::get('event-sync', [EventSyncController::class, 'index'])->name('event-sync.index');
        Route::post('event-sync/sources', [EventSyncController::class, 'store'])->name('event-sync.sources.store');
        Route::post('event-sync/sources/{source}/toggle', [EventSyncController::class, 'toggle'])->name('event-sync.sources.toggle');
        Route::post('event-sync/run', [EventSyncController::class, 'sync'])->name('event-sync.run');
        Route::get('event-suggestions', [EventSyncController::class, 'suggestions'])->name('event-suggestions.index');
        Route::post('event-suggestions/{suggestion}/review', [EventSyncController::class, 'reviewSuggestion'])->name('event-suggestions.review');
    });
});
