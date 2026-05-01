<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum Designation: string implements HasColor, HasIcon, HasLabel
{
    case MANAGER         = 'manager';
    case BUSINESS_HEAD   = 'business_head';
    case HUMAN_RESOURCES = 'human_resources';
    case EXECUTIVE       = 'executive';
    case CHANNEL_PARTNER = 'channel_partner'; 
     case PARTNER = 'partner'; 
     case TELECALLER = 'telecaller';

    public function getColor(): string
    {
        return match ($this) {
            self::MANAGER         => 'info',
            self::BUSINESS_HEAD   => 'success',
            self::HUMAN_RESOURCES => 'primary',
            self::EXECUTIVE       => 'warning',
            self::CHANNEL_PARTNER => 'danger',
            self::PARTNER => 'success',
            self::TELECALLER => 'secondary',
        };
    }

    public function getIcon(): BackedEnum
    {
        return match ($this) {
            self::MANAGER         => Heroicon::UserGroup,
            self::BUSINESS_HEAD   => Heroicon::Briefcase,
            self::HUMAN_RESOURCES => Heroicon::ClipboardDocument,
            self::EXECUTIVE       => Heroicon::User,
            self::CHANNEL_PARTNER => Heroicon::HandThumbUp,
            self::PARTNER => Heroicon::HandThumbUp,
            self::TELECALLER => Heroicon::Phone,
        };
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::MANAGER         => 'Manager',
            self::BUSINESS_HEAD   => 'Business Head',
            self::HUMAN_RESOURCES => 'Human Resources',
            self::EXECUTIVE       => 'Executive',
            self::CHANNEL_PARTNER => 'Channel Partner', // ✅ double n
            self::PARTNER => 'Partner', // ✅ double n
            self::TELECALLER => 'Telecaller',
        };
    }
}