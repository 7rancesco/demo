<?php

namespace App\Calendar\Domain\Model;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Index(name: 'idx_consultant', columns: ['consultant_id'])]
#[ORM\Index(name: 'idx_office', columns: ['office_id'])]

class Calendar
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;
    #[ORM\Column(type: 'datetime')]
    private \DateTimeImmutable $date;
    #[ORM\Column(type: 'string', length: 255)]
    private string $title;
    #[ORM\Column(type: 'text', length: 255)]
    private ?string $description;
    #[ORM\Column(name: 'consultant_id',type: 'integer')]
    private int $consultantId;
    #[ORM\Column(name: 'office_id',type: 'integer')]
    private int $office;
    #[ORM\Column(type: 'string', enumType: EventType::class)]
    private EventType $eventType;

    public function __construct(){}

    public static function create(
        \DateTimeImmutable $date,
        string $title,
        ?string $description,
        int $consultantId,
        int $office,
        EventType $eventType
    ):self
    {
        $self = new self();
        $self->date = $date;
        $self->title = $title;
        $self->description = $description;
        $self->consultantId = $consultantId;
        $self->office = $office;
        $self->eventType = $eventType;

        return $self;
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function getDate(): \DateTimeImmutable
    {
        return $this->date;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function getConsultantId(): int
    {
        return $this->consultantId;
    }
    public function getOffice(): int
    {
        return $this->office;
    }
    public function getEventType(): EventType
    {
        return $this->eventType;
    }
}