<?php

namespace App\Ticketing\Infrastructure\Symfony\EventSubscriber;

use App\Ticketing\Domain\Event\TicketCreated;
use App\Ticketing\Domain\Model\AuditEntry;
use App\Ticketing\Infrastructure\Symfony\Messenger\SendTicketEmailMessage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final class TicketCreatedSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private EntityManagerInterface $em,
        private MessageBusInterface $bus,
    ){}

    public static function getSubscribedEvents():array
    {
        return [
            TicketCreated::class => 'onTicketCreated'
        ];
    }

    public function onTicketCreated(TicketCreated $event): void
    {
        $this->em->persist(AuditEntry::forTicket(
            ticketId: $event->ticketId,
            action: 'ticket_created',
            actorUserId: $event->createdByUserId
        ));
        $this->em->flush();
        $this->bus->dispatch(new SendTicketEmailMessage(
            ticketId: $event->ticketId,
            userId: $event->createdByUserId,
            subject: 'Ticket created: ' . $event->title
        ));
    }
}