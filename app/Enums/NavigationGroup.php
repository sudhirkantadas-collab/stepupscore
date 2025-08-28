<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum NavigationGroup implements HasLabel
{
    case SETUP;
    case HRMS;

    public function getLabel(): string
    {
        return match ($this) {
            self::SETUP => 'Setup',
            self::HRMS => 'HRMS',
        };
    }

    // public function getIcon(): string
    // {
    //     return match ($this) {
    //         self::SETUP => 'heroicon-o-cog',
    //     };
    // }
}
