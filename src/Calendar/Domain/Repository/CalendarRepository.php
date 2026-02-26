<?php

namespace App\Calendar\Domain\Repository;

use App\Calendar\Domain\Model\Calendar;

interface CalendarRepository
{
    public function save(Calendar $calendar): void;
    public function find(int $id): ?Calendar;
}