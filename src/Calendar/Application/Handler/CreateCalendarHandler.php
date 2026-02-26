<?php

namespace App\Calendar\Application\Handler;

use App\Calendar\Application\Command\CreateCalendarCommand;
use App\Calendar\Domain\Event\CalendarEventCreated;
use App\Calendar\Domain\Model\Calendar;
use App\Calendar\Domain\Repository\CalendarRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

final class CreateCalendarHandler
{
    public function __construct(
        public CalendarRepository $calendarRepository,
        public EntityManagerInterface $entityManager,
        public EventDispatcherInterface  $dispatcher
    )
    {

    }

    public function __invoke(CreateCalendarCommand $calendarCommand): int
    {
        return $this->entityManager->wrapInTransaction(function () use ($calendarCommand) {
            $calendar= Calendar::create(
                date: $calendarCommand->date,
                title: $calendarCommand->title,
                description: $calendarCommand->description,
                consultantId: $calendarCommand->consultantId,
                office: $calendarCommand->office,
                eventType: $calendarCommand->eventType
            );
            $this->calendarRepository->save($calendar);
            $this->entityManager->flush();
            $this->dispatcher->dispatch(new CalendarEventCreated(
                $calendar->getTitle(),
                $calendar->getDate()
            ));
            return $calendar->getId();
        });
    }
}