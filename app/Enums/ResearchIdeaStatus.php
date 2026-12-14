<?php

namespace App\Enums;

enum ResearchIdeaStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Reviewed = 'reviewed';
    case Approved = 'approved';
    case Developed = 'developed';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Diajukan',
            self::Reviewed => 'Ditinjau',
            self::Approved => 'Disetujui',
            self::Developed => 'Dikembangkan',
            self::Archived => 'Diarsipkan',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Draft => 'secondary',
            self::Submitted => 'info',
            self::Reviewed => 'primary',
            self::Approved => 'success',
            self::Developed => 'purple',
            self::Archived => 'dark',
        };
    }
}
