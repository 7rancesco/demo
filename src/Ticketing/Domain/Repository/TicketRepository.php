<?php

namespace App\Ticketing\Domain\Repository;

use App\Ticketing\Domain\Model\Ticket;

interface TicketRepository
{
    public function save(Ticket $ticket): void;
    public function find(int $id): ?Ticket;
}