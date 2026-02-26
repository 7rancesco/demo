<?php

namespace App\Ticketing\Application\Handler;

use App\Ticketing\Application\Command\CreateTicketCommand;
use App\Ticketing\Domain\Event\TicketCreated;
use App\Ticketing\Domain\Model\Ticket;
use App\Ticketing\Domain\Repository\TicketRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

final class CreateTicketHandler
{
    public function __construct(
        private TicketRepository $repository,
        private EntityManagerInterface $em,
        private EventDispatcherInterface $dispatcher
    ){}

    public function __invoke(CreateTicketCommand $command): Ticket
    {
        return $this->em->wrapInTransaction(function () use ($command) {
            $ticket = Ticket::create(
                $command->title,
                $command->description,
                $command->category,
                $command->priority,
                $command->createdByUserId,
            );
            $this->repository->save($ticket);
            $this->em->flush();

            $event = new TicketCreated(
                ticketId: $ticket->getId(),
                createdByUserId: $ticket->getCreatedByUserId(),
                title: $ticket->getTitle(),
            );
            $this->dispatcher->dispatch($event);
            return $ticket;
        });
    }
}