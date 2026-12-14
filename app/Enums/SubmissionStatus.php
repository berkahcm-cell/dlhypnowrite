<?php

namespace App\Enums;

enum SubmissionStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Reviewed = 'reviewed';
    case RevisionRequested = 'revision_requested';
    case Resubmitted = 'resubmitted';
    case Graded = 'graded';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Dikumpulkan',
            self::Reviewed => 'Ditinjau',
            self::RevisionRequested => 'Diminta Revisi',
            self::Resubmitted => 'Dikumpulkan Ulang',
            self::Graded => 'Dinilai',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Draft => 'secondary',
            self::Submitted, self::Resubmitted => 'info',
            self::Reviewed => 'primary',
            self::RevisionRequested => 'warning',
            self::Graded => 'success',
        };
    }
}
