<?php

namespace App\Calendar\Domain\Event;

final class CalendarEventCreated
{
    public function __construct(
        public readonly string $title,
        public readonly \DateTimeImmutable $date
    ){}
}