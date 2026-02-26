<?php

namespace App\Calendar\Application\Command;

use App\Calendar\Domain\Model\EventType;

final class CreateCalendarCommand
{
    public function __construct(
        public readonly \DateTimeImmutable $date,
        public readonly string $title,
        public readonly ?string $description,
        public readonly int $consultantId,
        public readonly int $office,
        public readonly EventType $eventType
    )
    {

    }
}