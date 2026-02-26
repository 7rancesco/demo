<?php

namespace App\Calendar\Infrastructure\Symfony\Messenger;

use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class CalendarMessageHandler
{
    public function __construct(
        public LoggerInterface $logger,
    ){}

    public function __invoke(CalendarMessage $message): void
    {
        $this->logger->info(
            'New calendar event',
            [
                "title" => $message->title,
                "date" => $message->date->format('Y-m-d'),
            ]
        );
    }
}