<?php

namespace App\Enums;

enum UserRole: string
{
    case Lecturer = 'lecturer';
    case Student = 'student';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Lecturer => 'Dosen',
            self::Student => 'Mahasiswa',
            self::Admin => 'Administrator',
        };
    }
}
