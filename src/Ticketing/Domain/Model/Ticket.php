<?php

namespace App\Ticketing\Domain\Model;

use App\Ticketing\Domain\Event\TicketCreated;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tickets')]
#[ORM\Index(name: 'idx_ticket_status', columns: ['status'])]
#[ORM\Index(name: 'idx_ticket_created_by', columns: ['created_by_user_id'])]
#[ORM\Index(name: 'idx_ticket_assigned_to', columns: ['assigned_to_user_id'])]
#[ORM\Index(name: 'idx_ticket_created_at', columns: ['created_at'])]

class Ticket
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;
    #[ORM\Column(type: 'string', length: 255)]
    private ?string $title = null;
    #[ORM\Column(type: 'text')]
    private ?string $description = null;
    #[ORM\Column(type: 'string', length: 50)]
    private ?string $category = null;
    #[ORM\Column(type: 'smallint')]
    private int $priority;
    #[ORM\Column(enumType: TicketStatus::class)]
    private TicketStatus $status;
    #[ORM\Column(name: 'created_by_user_id', type: 'integer')]
    private int $createdByUserId;
    #[ORM\Column(name: 'assigned_to_user_id', type: 'integer', nullable: true)]
    private ?int $assignedToUserId = null;
    #[ORM\Column(name: 'created_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;
    #[ORM\Column(name: 'updated_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;
    #[ORM\Column(name: 'closed_at', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $closedAt = null;


    private array $domainEvents = [];
    private function record(object $event): void
    {
        $this->domainEvents[] = $event;
    }

    public function releaseDomainEvents(): array
    {
        $events = $this->domainEvents;
        $this->domainEvents = [];
        return $events;
    }


    private function __construct(){}

    private static function normalizeAndValidateDetails(
        string $title,
        string $description,
        string $category,
        int $priority
    ):array
    {
        $title= trim($title);
        $description = trim($description);
        $category = trim($category);

        if(mb_strlen($title) < 5){
            throw new \DomainException('Title must be at least 5 characters long');
        }
        if(mb_strlen($description) < 10){
            throw new \DomainException('Description must be at least 10 characters long');
        }
        if($category === '')
        {
            throw new \DomainException('Category cannot be empty');
        }
        if($priority < 1 || $priority > 5){
            throw new \DomainException('Priority must be between 1 and 5');
        }

        return [$title, $description, $category, $priority];
    }

    public static function create(
        string $title,
        string $description,
        string $category,
        int $priority,
        int $createdByUserId
    ): self {

        [$title, $description, $category, $priority] = self::normalizeAndValidateDetails($title, $description, $category, $priority);

        $now= new \DateTimeImmutable();

        $self = new self();
        $self->title = $title;
        $self->description = $description;
        $self->category = $category;
        $self->priority = $priority;
        $self->status = TicketStatus::OPEN;
        $self->createdByUserId = $createdByUserId;
        $self->createdAt = $now;
        $self->updatedAt = $now;

        $self->record(new TicketCreated(
            ticketId: 0,
            createdByUserId: $self->createdByUserId,
            title: $self->title,
        ));

        return $self;
    }

    private function touch(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function assignTo(int $operatorUserId): void
    {
        if($this->status == TicketStatus::CLOSED){
            throw new \DomainException('Cannot assign to a ticket closed');
        }
        $this->assignedToUserId = $operatorUserId;
        $this->status = TicketStatus::ASSIGNED;
        $this->touch();
    }

    public function close(): void
    {
        $this->closedAt = new \DateTimeImmutable();
        $this->status = TicketStatus::CLOSED;
        $this->touch();
    }

    public function updateDetails(
        string $title,
        string $description,
        string $category,
        int $priority,
    ): void
    {
        if($this->status === TicketStatus::CLOSED){
            throw new \DomainException('Cannot update ticket closed');
        }

        [$title, $description, $category, $priority] = self::normalizeAndValidateDetails($title, $description, $category, $priority);

        $this->title = $title;
        $this->description = $description;
        $this->category = $category;
        $this->priority = $priority;
        $this->touch();
    }


    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getCategory(): string { return $this->category; }
    public function getPriority(): int { return $this->priority; }
    public function getStatus(): TicketStatus { return $this->status; }
    public function getCreatedByUserId(): int { return $this->createdByUserId; }
    public function getAssignedToUserId(): ?int { return $this->assignedToUserId; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): \DateTimeImmutable { return $this->updatedAt; }
    public function getClosedAt(): ?\DateTimeImmutable { return $this->closedAt; }

}