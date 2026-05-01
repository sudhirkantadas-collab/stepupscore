<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum Department: string implements HasColor, HasIcon, HasLabel
{
    case SALES = 'sales';
    case MANAGEMENT = 'management';
    case SUPPORT = 'support';
    case PARTNER= 'partner';
    case SALES_SUPPORT = 'sales_support';
    case TELECALLER = 'telecaller';



    public function getColor(): string
    {
        return match ($this) {
            self::SALES => 'info',
            self::MANAGEMENT => 'success',
            self::SUPPORT => 'primary',
            self::PARTNER => 'warning',
            self::SALES_SUPPORT => 'danger',
            self::TELECALLER => 'secondary',
        };
    }

    public function getIcon(): BackedEnum
    {
        return match ($this) {
            self::SALES => Heroicon::Briefcase,
            self::MANAGEMENT => Heroicon::Cog8Tooth,
            self::SUPPORT => Heroicon::UserGroup,
            self::PARTNER => Heroicon::HandThumbUp,
            self::SALES_SUPPORT => Heroicon::Lifebuoy,
            self::TELECALLER => Heroicon::Phone,
        };
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::SALES => 'Sales',
            self::MANAGEMENT => 'Management',
            self::SUPPORT => 'Support',
            self::PARTNER => 'Partner',
            self::SALES_SUPPORT => 'Sales Support',
            self::TELECALLER => 'Telecaller',
        };
    }
}
