<?php

namespace App\Enums;

enum TicketStatus: int
{
    case Open      = 0;
    case OnHandle  = 2;
    case DoneIT    = 4;
    case Closed    = 5;
    case ReHandle  = 7;

    public function label(): string
    {
        return match ($this) {
            self::Open     => 'Open',
            self::OnHandle => 'On Handle',
            self::DoneIT   => 'Done IT',
            self::Closed   => 'Closed',
            self::ReHandle => 'Re-handle',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Open     => 'dark',
            self::OnHandle => 'info',
            self::DoneIT   => 'primary',
            self::Closed   => 'success',
            self::ReHandle => 'danger',
        };
    }

    public function menuBadgeClass(): string
    {
        return match ($this) {
            self::Open     => 'warning',
            self::OnHandle => 'info',
            self::DoneIT   => 'primary',
            self::Closed   => 'success',
            self::ReHandle => 'danger',
        };
    }

    public static function labelFor(int $value): string
    {
        return self::tryFrom($value)?->label() ?? 'Unknown';
    }

    public static function badgeFor(int $value): string
    {
        return self::tryFrom($value)?->badgeClass() ?? 'light';
    }

    public static function menuBadgeFor(int $value): string
    {
        return self::tryFrom($value)?->menuBadgeClass() ?? 'light';
    }

    /** Returns [value => label] array for dropdowns/exports */
    public static function options(): array
    {
        $result = [];
        foreach (self::cases() as $case) {
            $result[$case->value] = $case->label();
        }
        return $result;
    }
}
