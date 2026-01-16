<?php

namespace App\Enums;

enum Greeting: string
{
    case Hello = 'Hello';
    case Hi = 'Hi';
    case Hey = 'Hey';
    case Howdy = 'Howdy';

    public static function toArray(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [$case->value => $case->value])
            ->toArray();
    }
}
