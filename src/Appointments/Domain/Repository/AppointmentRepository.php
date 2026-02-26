<?php

namespace App\Appointments\Domain\Repository;

use App\Appointments\Domain\Model\Appointment;

interface AppointmentRepository
{
    public function save(Appointment $appointment): void;
    public function find(int $id): ?Appointment;
}