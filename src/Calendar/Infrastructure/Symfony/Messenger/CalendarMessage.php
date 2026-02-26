<?php

namespace App\Calendar\Infrastructure\Symfony\Messenger;

final class CalendarMessage
{
    public function __construct(
        public readonly string $title,
        public readonly \DateTimeImmutable $date
    ){}
}