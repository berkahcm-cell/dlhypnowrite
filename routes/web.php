<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiscussionController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HypnoLiteracyController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPortfolioController;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ReflectionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResearchIdeaController;
use App\Http\Controllers\ResearchInnovationController;
use App\Http\Controllers\ResearchOpportunityController;
use App\Http\Controllers\ResearchDatasetController;
use App\Http\Controllers\ResearchProjectController;
use App\Http\Controllers\ResearchProposalController;
use App\Http\Controllers\RubricController;
use App\Http\Controllers\ResearchPublicationController;
use App\Http\Controllers\ResearchReferenceController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');
Route::get('/program', [HomeController::class, 'program'])->name('program');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/galeri/{portfolio}', [PublicPortfolioController::class, 'show'])->name('gallery.show');
Route::get('/panduan-pwa', [HomeController::class, 'pwaGuide'])->name('pwa.guide');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');
Route::get('/offline', fn () => view('offline'))->name('offline');
Route::get('/avatars/{user}', [AvatarController::class, 'show'])->name('profile.avatar');
Route::get('/agenda', [EventController::class, 'index'])->name('events.index');
Route::middleware(['auth', 'active'])->get('/agenda/saya', [EventController::class, 'mine'])->name('events.mine');
Route::get('/agenda/{event:slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/agenda/{event:slug}/poster', [EventController::class, 'poster'])->name('events.poster');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::get('/classes/{class}/students', [EnrollmentController::class, 'index'])->name('classes.students.index');
    Route::post('/classes/{class}/students', [EnrollmentController::class, 'store'])->name('classes.students.store');
    Route::post('/classes/{class}/students/import', [EnrollmentController::class, 'import'])->name('classes.students.import');
    Route::delete('/classes/{class}/students/{enrollment}', [EnrollmentController::class, 'destroy'])->name('classes.students.destroy');
    Route::get('/materials/{material}', [MaterialController::class, 'show'])->name('materials.show');
    Route::get('/materials/{material}/download', [MaterialController::class, 'download'])->name('materials.download');

    Route::get('/assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
    Route::post('/assignments/{assignment}/submit', [SubmissionController::class, 'store'])->name('submissions.store');
    Route::post('/submissions/{submission}/grade', [SubmissionController::class, 'grade'])->name('submissions.grade');
    Route::get('/assignments/{assignment}/rubric', [RubricController::class, 'index'])->name('assignments.rubric.index');
    Route::post('/assignments/{assignment}/rubric/criteria', [RubricController::class, 'store'])->name('assignments.rubric.store');
    Route::delete('/assignments/{assignment}/rubric/criteria/{criterion}', [RubricController::class, 'destroy'])->name('assignments.rubric.destroy');

    Route::get('/discussions/{topic}', [DiscussionController::class, 'show'])->name('discussions.show');
    Route::post('/discussions', [DiscussionController::class, 'store'])->name('discussions.store');
    Route::post('/discussions/{topic}/reply', [DiscussionController::class, 'reply'])->name('discussions.reply');
    Route::post('/discussion-posts/{post}/like', [DiscussionController::class, 'like'])->name('discussions.like');

    Route::get('/reflections', [ReflectionController::class, 'index'])->name('reflections.index');
    Route::post('/reflections', [ReflectionController::class, 'store'])->name('reflections.store');

    Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/start', [QuizController::class, 'start'])->name('quizzes.start');
    Route::get('/quizzes/{quiz}/attempts/{attempt}', [QuizController::class, 'take'])->name('quizzes.take');
    Route::post('/quizzes/{quiz}/attempts/{attempt}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/{quiz}/attempts/{attempt}/result', [QuizController::class, 'result'])->name('quizzes.result');
    Route::get('/quizzes/{quiz}/results', [QuizController::class, 'results'])->name('quizzes.results');
    Route::get('/quizzes/{quiz}/results/export/{format}', [QuizController::class, 'exportResults'])->name('quizzes.results.export');

    Route::get('/hypno-literacy', [HypnoLiteracyController::class, 'index'])->name('hypno.index');
    Route::post('/hypno-literacy/{content}/play', [HypnoLiteracyController::class, 'record'])->name('hypno.record');

    Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
    Route::post('/portfolio', [PortfolioController::class, 'store'])->name('portfolio.store');

    Route::post('/agenda/{event:slug}/register', [EventController::class, 'register'])->name('events.register');
    Route::delete('/agenda/{event:slug}/register', [EventController::class, 'cancel'])->name('events.cancel');

    Route::prefix('research')->name('research.')->group(function () {
        Route::get('/ideas', [ResearchIdeaController::class, 'index'])->name('ideas.index');
        Route::get('/ideas/create', [ResearchIdeaController::class, 'create'])->name('ideas.create');
        Route::post('/ideas', [ResearchIdeaController::class, 'store'])->name('ideas.store');
        Route::get('/ideas/{idea}', [ResearchIdeaController::class, 'show'])->name('ideas.show');
        Route::post('/ideas/{idea}/review', [ResearchIdeaController::class, 'review'])->name('ideas.review');

        Route::get('/projects', [ResearchProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/{project}', [ResearchProjectController::class, 'show'])->name('projects.show');

        Route::get('/proposals', [ResearchProposalController::class, 'index'])->name('proposals.index');
        Route::get('/proposals/create', [ResearchProposalController::class, 'create'])->name('proposals.create');
        Route::post('/proposals', [ResearchProposalController::class, 'store'])->name('proposals.store');
        Route::get('/proposals/{proposal}/edit', [ResearchProposalController::class, 'edit'])->name('proposals.edit');
        Route::put('/proposals/{proposal}', [ResearchProposalController::class, 'update'])->name('proposals.update');
        Route::post('/proposals/{proposal}/review', [ResearchProposalController::class, 'review'])->name('proposals.review');
        Route::get('/proposals/{proposal}/export/{format}', [ResearchProposalController::class, 'export'])->name('proposals.export');

        Route::get('/references', [ResearchReferenceController::class, 'index'])->name('references.index');
        Route::post('/references', [ResearchReferenceController::class, 'store'])->name('references.store');

        Route::get('/publications', [ResearchPublicationController::class, 'index'])->name('publications.index');
        Route::post('/publications', [ResearchPublicationController::class, 'store'])->name('publications.store');

        Route::get('/datasets', [ResearchDatasetController::class, 'index'])->name('datasets.index');
        Route::post('/datasets', [ResearchDatasetController::class, 'store'])->name('datasets.store');
        Route::get('/datasets/{dataset}/download', [ResearchDatasetController::class, 'download'])->name('datasets.download');
        Route::delete('/datasets/{dataset}', [ResearchDatasetController::class, 'destroy'])->name('datasets.destroy');

        Route::get('/innovations', [ResearchInnovationController::class, 'index'])->name('innovations.index');
        Route::post('/innovations', [ResearchInnovationController::class, 'store'])->name('innovations.store');
        Route::put('/innovations/{innovation}', [ResearchInnovationController::class, 'update'])->name('innovations.update');
        Route::delete('/innovations/{innovation}', [ResearchInnovationController::class, 'destroy'])->name('innovations.destroy');

        Route::get('/opportunities', [ResearchOpportunityController::class, 'index'])->name('opportunities.index');
        Route::post('/opportunities', [ResearchOpportunityController::class, 'store'])->name('opportunities.store');
        Route::put('/opportunities/{opportunity}', [ResearchOpportunityController::class, 'update'])->name('opportunities.update');
        Route::delete('/opportunities/{opportunity}', [ResearchOpportunityController::class, 'destroy'])->name('opportunities.destroy');
        Route::post('/opportunities/{opportunity}/verify', [ResearchOpportunityController::class, 'verify'])->name('opportunities.verify');
    });

    Route::get('/pwa', [PwaController::class, 'index'])->name('pwa.index');
    Route::post('/pwa/devices', [PwaController::class, 'registerDevice'])->name('pwa.devices.register');
    Route::delete('/pwa/devices/{device}', [PwaController::class, 'unregisterDevice'])->name('pwa.devices.unregister');
    Route::post('/pwa/sync-logs', [PwaController::class, 'syncLog'])->name('pwa.sync-logs');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::get('/notifications/preferences', [NotificationController::class, 'preferences'])->name('notifications.preferences');
    Route::put('/notifications/preferences', [NotificationController::class, 'updatePreferences'])->name('notifications.preferences.update');

    Route::middleware('role:lecturer,admin')->prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/academic', [ReportController::class, 'academic'])->name('academic');
        Route::get('/research', [ReportController::class, 'research'])->name('research');
        Route::get('/pwa', [ReportController::class, 'pwa'])->name('pwa');
        Route::get('/{type}/export/{format}', [ReportController::class, 'export'])->name('export');
    });
});
