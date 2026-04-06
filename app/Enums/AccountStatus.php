<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AccountStatus: string implements HasLabel
{
    case Active = 'Active';
    case Closed = 'Closed';
    case WrittenOff = 'WrittenOff';
    case Settled = 'Settled';
    case SuitFiled = 'SuitFiled';
    case Foreclosed = 'Foreclosed';
    case Substandard = 'Substandard';
    case Defaulted = 'Defaulted';

    /**
     * Parse CIBIL report string variations into AccountStatus enum
     */
    public static function fromCibilString(string $status): self
    {
        $normalized = strtoupper(trim($status));
        $normalized = str_replace(['-', '_', ' '], '', $normalized);

        return match (true) {
            str_contains($normalized, 'WRITEOFF') || str_contains($normalized, 'WRITTENOFF') => self::WrittenOff,
            str_contains($normalized, 'SETTLEMENT') || str_contains($normalized, 'SETTLED') => self::Settled,
            str_contains($normalized, 'SUITFILED') || str_contains($normalized, 'SUIT') => self::SuitFiled,
            str_contains($normalized, 'FORECLOSURE') || str_contains($normalized, 'FORECLOSED') => self::Foreclosed,
            str_contains($normalized, 'SUBSTANDARD') || str_contains($normalized, 'SUB') => self::Substandard,
            str_contains($normalized, 'DEFAULT') => self::Defaulted,
            str_contains($normalized, 'CLOSED') => self::Closed,
            str_contains($normalized, 'ACTIVE') || str_contains($normalized, 'CURRENT') => self::Active,
            default => self::Active,
        };
    }

    public function isNegative(): bool
    {
        return in_array($this, [
            self::WrittenOff,
            self::Settled,
            self::SuitFiled,
            self::Foreclosed,
            self::Substandard,
            self::Defaulted,
        ]);
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Closed => 'Closed',
            self::WrittenOff => 'Written Off',
            self::Settled => 'Settled',
            self::SuitFiled => 'Suit Filed',
            self::Foreclosed => 'Foreclosed',
            self::Substandard => 'Substandard',
            self::Defaulted => 'Defaulted',
        };
    }
}
