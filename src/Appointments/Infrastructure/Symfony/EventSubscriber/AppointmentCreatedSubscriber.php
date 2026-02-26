<?php

namespace App\Appointments\Infrastructure\Symfony\EventSubscriber;

use App\Appointments\Domain\Event\AppointmentCreated;
use App\Appointments\Infrastructure\Symfony\Messenger\AppointmentNotice;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final class AppointmentCreatedSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly MessageBusInterface $bus
    ){}
    public static function getSubscribedEvents(): array
    {
        return [
            AppointmentCreated::class => ['onAppointmentCreated']
        ];
    }

    public function onAppointmentCreated(AppointmentCreated $message):void
    {
        $this->bus->dispatch(new AppointmentNotice(
            message: 'id: ' . $message->id,
        ));
    }
}