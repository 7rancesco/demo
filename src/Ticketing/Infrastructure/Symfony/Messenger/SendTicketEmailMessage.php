<?php

namespace App\Ticketing\Infrastructure\Symfony\Messenger;

final class SendTicketEmailMessage
{
    public function __construct(
        public readonly int $ticketId,
        public readonly int $userId,
        public readonly string $subject,
    ) {}
}