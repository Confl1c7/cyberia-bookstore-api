<?php

namespace App\Enums;

enum ReviewVoteType: string
{
    case Up = 'up';
    case Down = 'down';

    public function scoreValue(): int
    {
        return match ($this) {
            self::Up => 1,
            self::Down => -1,
        };
    }
}
