<?php

namespace App\Ticketing\Domain\Event;

final class TicketCreated
{
    public function __construct(
        public readonly int $ticketId,
        public readonly int $createdByUserId,
        public readonly string $title,
    ) {}
}