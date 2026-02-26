<?php

namespace App\Appointments\Domain\Model;

enum AppointmentCategory: string
{
    case PROPOSAL = 'proposal';
    case PRACTICE = 'practice';
}