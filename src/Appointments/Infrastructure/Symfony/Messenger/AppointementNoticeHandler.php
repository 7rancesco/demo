<?php

namespace App\Appointments\Infrastructure\Symfony\Messenger;

use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class AppointementNoticeHandler
{
    public function __construct(private LoggerInterface $logger) {}
    public function __invoke(AppointmentNotice $appointmentNotice): void
    {
        $this->logger->info('Appointment created', [
            'message' => $appointmentNotice->message,
        ]);
    }
}