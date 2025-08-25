<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasColor, HasLabel
{
    case Admin = 'admin';
    case Agent = 'agent';
    case HR = 'hr';
    case EMPLOYEE = 'employee';

    public function getColor(): string
    {
        return match ($this) {
            self::Admin => 'red',
            self::Agent => 'blue',
            self::HR => 'green',
            self::EMPLOYEE => 'yellow',
        };
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Agent => 'Agent',
            self::HR => 'HR',
            self::EMPLOYEE => 'Employee',
        };
    }
}
