<?php

namespace App\Calendar\Infrastructure\Symfony\Subscriber;

use App\Calendar\Domain\Event\CalendarEventCreated;
use App\Calendar\Infrastructure\Symfony\Messenger\CalendarMessage;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Messenger\MessageBusInterface;

class CalendarCreateSubscriber implements EventSubscriberInterface
{
    public function __construct(
        public MessageBusInterface $messageBus
    )
    {

    }
    public static function getSubscribedEvents():array
    {
        return [CalendarEventCreated::class => 'onCalendarEventCreated'];
    }

    public function onCalendarEventCreated(CalendarEventCreated $event): void
    {
        $this->messageBus->dispatch(new CalendarMessage(
            $event->title,
            $event->date
        ));
    }
}