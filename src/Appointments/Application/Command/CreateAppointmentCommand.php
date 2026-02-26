<?php

namespace App\Appointments\Application\Command;

use App\Appointments\Domain\Model\AppointmentCategory;

final class CreateAppointmentCommand
{
    public function __construct(
        public readonly int $userId,
        public readonly \DateTimeImmutable $date,
        public readonly AppointmentCategory $category,
        public readonly ?string $officeAddress= null,
        public readonly ?string $note= null
    ){}
}