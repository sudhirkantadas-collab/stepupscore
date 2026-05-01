<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum UserRole: string implements HasColor, HasIcon, HasLabel
{
    case ADMIN = 'admin';
    case BANKER = 'banker';
    case HR = 'hr';
    case EXECUTIVE = 'executive';
    case PARTNER = 'partner';
    case TELECALLER = 'telecaller';


    public function getColor(): string
    {
        return match ($this) {
            self::ADMIN => 'danger',
            self::BANKER => 'primary',
            self::HR => 'success',
            self::EXECUTIVE => 'info',
            self::PARTNER => 'warning',
            self::TELECALLER => 'secondary',
        };
    }

    public function getIcon(): BackedEnum
    {
        return match ($this) {
            self::ADMIN => Heroicon::User,
            self::BANKER => Heroicon::User,
            self::HR => Heroicon::User,
            self::EXECUTIVE => Heroicon::User,
            self::PARTNER => Heroicon::User,
            self::TELECALLER => Heroicon::User,
        };
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::ADMIN => 'Administrator',
            self::BANKER => 'Banker',
            self::HR => 'HR',
            self::EXECUTIVE => 'Executive',
            self::PARTNER => 'Partner',
            self::TELECALLER => 'Telecaller',
        };
    }
}
