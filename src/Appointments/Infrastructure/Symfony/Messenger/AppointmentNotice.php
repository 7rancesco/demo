<?php

namespace App\Appointments\Infrastructure\Symfony\Messenger;

final class AppointmentNotice
{
    public function __construct(
        public readonly string $message
    ){}
}