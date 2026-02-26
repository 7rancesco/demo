<?php

namespace App\Ticketing\Infrastructure\Doctrine;

use App\Ticketing\Domain\Model\Ticket;
use App\Ticketing\Domain\Repository\TicketRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\OptimisticLockException;

final class DoctrineTicketRepository implements TicketRepository
{
    public function __construct(
        private EntityManagerInterface $em
    ){}
    public function save(Ticket $ticket): void
    {
        $this->em->persist($ticket);
    }

    /**
     * @throws OptimisticLockException
     * @throws ORMException
     */
    public function find(int $id): ?Ticket
    {
        return $this->em->find(Ticket::class, $id);
    }

}