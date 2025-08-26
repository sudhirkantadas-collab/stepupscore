<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum Designation: string implements HasColor, HasIcon, HasLabel
{
    case MANAGER = 'manager';
    case BUSINESS_HEAD = 'business_head';
    case HUMAN_RESOURCES = 'human_resources';

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::MANAGER => 'info',
            self::BUSINESS_HEAD => 'success',
            self::HUMAN_RESOURCES => 'primary',
        };
    }

    public function getIcon(): string|BackedEnum|null
    {
        return match ($this) {
            self::MANAGER => Heroicon::UserGroup,
            self::BUSINESS_HEAD => Heroicon::Briefcase,
            self::HUMAN_RESOURCES => Heroicon::ClipboardDocument,
        };
    }

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::MANAGER => 'Manager',
            self::BUSINESS_HEAD => 'Business Head',
            self::HUMAN_RESOURCES => 'Human Resources',
        };
    }
}
