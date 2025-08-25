<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum Department: string implements HasColor, HasLabel
{
    case SALES = 'sales';
    case MANAGEMENT = 'management';
    case SUPPORT = 'support';

    public function getColor(): string
    {
        return match ($this) {
            self::SALES => 'blue',
            self::MANAGEMENT => 'green',
            self::SUPPORT => 'yellow',
        };
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::SALES => 'Sales',
            self::MANAGEMENT => 'Management',
            self::SUPPORT => 'Support',
        };
    }
}
