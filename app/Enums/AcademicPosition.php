<?php

namespace App\Enums;

enum AcademicPosition: string
{
    case ASSISTANT = 'ASSISTANT';
    case ASSOCIATED = 'ASSOCIATED';
    case PROFESSOR = 'PROFESSOR';
    case INVITED_TEACHER = 'INVITED_TEACHER';

    public function getLabel(): string
    {
        return match ($this) {
            self::ASSISTANT => 'ასისტენტ პროფესორი',
            self::ASSOCIATED => 'ასოცირებული პროფესორი',
            self::INVITED_TEACHER => 'მოწვეული მასწავლებელი',
            self::PROFESSOR => 'პროფესორი',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::ASSISTANT => 'primary',
            self::ASSOCIATED => 'secondary',
            self::INVITED_TEACHER => 'secondary',
            self::PROFESSOR => 'success',
        };
    }
}
