<?php

namespace App\Ticketing\Infrastructure\Symfony\Messenger;

use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class SendTicketEmailHandler
{
    public function __construct(private LoggerInterface $logger) {}
    public function __invoke(SendTicketEmailMessage $message): void
    {
        $this->logger->info(
            'Sending ticket email',
            [
                'ticketId' => $message->ticketId,
                'userId' => $message->userId,
                'subject' => $message->subject
            ]
        );
    }
}