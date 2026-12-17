<?php

namespace App\Enums;

enum BookSort: string
{
    case Oldest = 'created_at';
    case Newest = '-created_at';
    case PriceAsc = 'price';
    case PriceDesc = '-price';
    case YearAsc = 'year';
    case YearDesc = '-year';

    public function column(): string
    {
        return match ($this) {
            self::Oldest, self::Newest => 'created_at',
            self::PriceAsc, self::PriceDesc => 'price',
            self::YearAsc, self::YearDesc => 'published_year',
        };
    }

    public function direction(): string
    {
        return str_starts_with($this->value, '-') ? 'desc' : 'asc';
    }
}
