<?php

namespace App\Enums;

enum ReviewSort: string
{
    case Oldest = 'created_at';
    case Newest = '-created_at';
    case RatingAsc = 'rating';
    case RatingDesc = '-rating';

    public function column(): string
    {
        return match ($this) {
            self::Oldest, self::Newest => 'created_at',
            self::RatingAsc, self::RatingDesc => 'rating',
        };
    }

    public function direction(): string
    {
        return str_starts_with($this->value, '-') ? 'desc' : 'asc';
    }
}
