<?php

namespace App\Calendar\Web\Form;
use App\Calendar\Domain\Model\EventType;
use Symfony\Component\Validator\Constraints as Assert;
final class CalendarDTO
{
    #[Assert\NotBlank]
    public string $title;
    public ?string $description= null;
    #[Assert\NotBlank]
    public \DateTimeInterface $date;
    #[Assert\NotBlank]
    public int $consultant_id;
    #[Assert\NotBlank]
    public EventType $event_type;
    #[Assert\NotBlank]
    public int $office_id;
}