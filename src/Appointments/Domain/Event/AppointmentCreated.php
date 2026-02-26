<?php

namespace App\Appointments\Domain\Event;

final class AppointmentCreated
{
    public function __construct(
        public readonly int $id,
        public readonly int $userId,
        public readonly \DateTimeImmutable $date
    ){}
}