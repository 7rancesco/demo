<?php

namespace App\Appointments\Application\Handler;

use App\Appointments\Application\Command\CreateAppointmentCommand;
use App\Appointments\Domain\Event\AppointmentCreated;
use App\Appointments\Domain\Model\Appointment;
use App\Appointments\Domain\Repository\AppointmentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

final class CreateAppointmentHandler
{
    public function __construct(
        private AppointmentRepository $appointmentRepository,
        private EntityManagerInterface $em,
        private EventDispatcherInterface $eventDispatcher
    ){}

    public function __invoke(CreateAppointmentCommand $command): Appointment
    {
        return $this->em->wrapInTransaction(function () use ($command) {
            $appointment= Appointment::createAppointment(
                $command->userId,
                $command->date,
                $command->category,
                $command->officeAddress,
                $command->note
            );
            $this->appointmentRepository->save($appointment);
            $this->em->flush();
            $this->eventDispatcher->dispatch(new AppointmentCreated(
                id: $appointment->getId(),
                userId: $appointment->getUserId(),
                date: $appointment->getDate(),
            ));
            return $appointment;
        });
    }
}