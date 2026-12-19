<?php

namespace App\Enums;

enum DurationUnit: string
{
    case Day = 'day';
    case Week = 'week';
    case Month = 'month';
    case Year = 'year';

    public function days(): int
    {
        return match ($this) {
            self::Day => 1,
            self::Week => 7,
            self::Month => 30,
            self::Year => 365,
        };
    }

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function pluralLabel(): string
    {
        return $this->label().'s';
    }
}
