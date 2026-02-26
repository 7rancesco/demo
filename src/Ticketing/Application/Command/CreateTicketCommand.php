<?php

namespace App\Ticketing\Application\Command;

final class CreateTicketCommand
{
    public function __construct(
        public readonly string $title,
        public readonly string $description,
        public readonly string $category,
        public readonly int $priority,
        public readonly int $createdByUserId
    ){}
}