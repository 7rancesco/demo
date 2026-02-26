<?php

namespace App\Appointments\Domain\Model;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'appointment')]
#[ORM\Index(name: 'user_id', columns: ['created_by_user_id'])]
#[ORM\Index(name: 'consultant_id', columns: ['assign_to_consultant'])]

class Appointment
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $date;

    #[ORM\Column(name: 'created_by_user_id', type: 'integer')]
    private int $userId;

    #[ORM\Column(name: 'assign_to_consultant', type: 'integer', nullable: true)]
    private ?int $consultantId= null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $officeAddress= null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $meetLink= null;

    #[ORM\Column(enumType: AppointmentCategory::class)]
    private AppointmentCategory $category;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $note= null;

    public function getId(): int{return $this->id;}
    public function getDate(): \DateTimeImmutable { return $this->date; }
    public function getUserId(): int{ return $this->userId; }
    public function getConsultantId(): ?int { return $this->consultantId; }
    public function getOfficeAddress(): ?string { return $this->officeAddress; }
    public function getMeetLink(): ?string { return $this->meetLink; }
    public function getCategory(): AppointmentCategory { return $this->category; }
    public function getNote(): ?string { return $this->note; }

    private function __construct(){}

    public static function createAppointment(
        int $userId,
        \DateTimeImmutable $date,
        AppointmentCategory $category,
        ?string $officeAddress= null,
        ?string $note= null
    ):self
    {
        $self= new self();
        $self->userId = $userId;
        $self->date = $date;
        $self->category = $category;
        $self->officeAddress = $officeAddress;
        $self->note = $note;
        if($officeAddress === NULL)
        {
            $self->meetLink= 'https://meet.test/1234';
        }

        return $self;
    }
}