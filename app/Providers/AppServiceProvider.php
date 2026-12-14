<?php

namespace App\Providers;

use App\Models\Assignment;
use App\Models\LearningMaterial;
use App\Models\Quiz;
use App\Models\ResearchIdea;
use App\Models\ResearchProposal;
use App\Models\Submission;
use App\Observers\AssignmentObserver;
use App\Observers\LearningMaterialObserver;
use App\Observers\QuizObserver;
use App\Observers\ResearchIdeaObserver;
use App\Observers\ResearchProposalObserver;
use App\Observers\SubmissionObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Assignment::observe(AssignmentObserver::class);
        LearningMaterial::observe(LearningMaterialObserver::class);
        Quiz::observe(QuizObserver::class);
        Submission::observe(SubmissionObserver::class);
        ResearchIdea::observe(ResearchIdeaObserver::class);
        ResearchProposal::observe(ResearchProposalObserver::class);
    }
}
