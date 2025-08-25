<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum Designation: string implements HasColor, HasLabel
{
    case MANAGER = 'manager';
    case BUSINESS_HEAD = 'business_head';
    case HUMAN_RESOURCES = 'human_resources';

    public function getColor(): string
    {
        return match ($this) {
            self::MANAGER => 'blue',
            self::BUSINESS_HEAD => 'green',
            self::HUMAN_RESOURCES => 'yellow',
        };
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::MANAGER => 'Manager',
            self::BUSINESS_HEAD => 'Business Head',
            self::HUMAN_RESOURCES => 'Human Resources',
        };
    }
}
