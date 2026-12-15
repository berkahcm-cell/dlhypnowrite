<?php

namespace App\Models;

use App\Enums\UserRole;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $attributes = [
        'role' => 'student',
        'is_active' => true,
    ];

    public const NOTIFICATION_CATEGORIES = [
        'materials' => 'Materi baru',
        'assignments' => 'Tugas baru',
        'deadlines' => 'Pengingat tenggat',
        'feedback' => 'Nilai & umpan balik',
        'quiz' => 'Quiz baru',
        'discussions' => 'Balasan diskusi',
        'research' => 'Riset & proposal',
        'events' => 'Workshop & seminar',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'identifier',
        'phone',
        'program',
        'bio',
        'avatar_path',
        'is_active',
        'last_login_at',
        'notification_preferences',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'notification_preferences' => 'array',
        ];
    }

    public function isLecturer(): bool
    {
        return $this->role === UserRole::Lecturer;
    }

    public function isStudent(): bool
    {
        return $this->role === UserRole::Student;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active && in_array($this->role, [UserRole::Admin, UserRole::Lecturer], true);
    }

    public function getFilamentAvatarUrl(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        return route('profile.avatar', [
            'user' => $this,
            'v' => $this->updated_at?->timestamp,
        ]);
    }

    public function taughtCourses(): HasMany
    {
        return $this->hasMany(Course::class, 'lecturer_id');
    }

    public function enrolledClasses(): BelongsToMany
    {
        return $this->belongsToMany(ClassRoom::class, 'enrollments', 'user_id', 'class_id')
            ->withPivot(['status', 'enrolled_at'])
            ->withTimestamps();
    }

    public function isEnrolledIn(ClassRoom $class): bool
    {
        return $this->enrolledClasses()->whereKey($class->id)->wherePivot('status', 'active')->exists();
    }

    public function canAccessClass(ClassRoom $class): bool
    {
        return $this->isAdmin()
            || $class->lecturer_id === $this->id
            || $class->course?->lecturer_id === $this->id
            || ($this->isStudent() && $this->isEnrolledIn($class));
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function reflections(): HasMany
    {
        return $this->hasMany(Reflection::class);
    }

    public function researchIdeas(): HasMany
    {
        return $this->hasMany(ResearchIdea::class);
    }

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class);
    }

    public function materialProgress(): HasMany
    {
        return $this->hasMany(MaterialProgress::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function eventRegistrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function wantsNotification(string $category): bool
    {
        $preferences = $this->notification_preferences ?? [];

        return (bool) ($preferences['categories'][$category] ?? true);
    }

    public function wantsEmailNotifications(): bool
    {
        $preferences = $this->notification_preferences ?? [];

        return (bool) ($preferences['email'] ?? true);
    }
}
