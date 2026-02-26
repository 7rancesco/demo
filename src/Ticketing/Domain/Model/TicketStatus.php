<?php

namespace App\Ticketing\Domain\Model;

enum TicketStatus: string
{
    case OPEN = 'open';
    case ASSIGNED = 'assigned';
    case CLOSED = 'closed';
}