<?php

namespace App\Ticketing\Domain\Model;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'audit_entries')]
#[ORM\Index(name: 'idx_audit_ticket', columns: ['ticket_id'])]

final class AuditEntry
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'ticket_id', type: 'integer')]
    private ?int $ticketId = null;

    #[ORM\Column(length: 50)]
    private string $action;

    #[ORM\Column(name: 'actor_user_id',type: 'integer')]
    private int $actorUserId;

    #[ORM\Column(name: 'created_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    public function __construct() {}

    public static function forTicket(int $ticketId, string $action, int $actorUserId): self
    {
        $self = new self();
        $self->ticketId = $ticketId;
        $self->action = $action;
        $self->actorUserId = $actorUserId;
        $self->createdAt = new \DateTimeImmutable();
        return $self;
    }

}