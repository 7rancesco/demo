<?php

namespace App\Appointments\Infrastructure\Doctrine;

use App\Appointments\Domain\Model\Appointment;
use App\Appointments\Domain\Repository\AppointmentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\OptimisticLockException;

final class DoctrineAppointmentRepository implements AppointmentRepository
{
    public function __construct(private readonly EntityManagerInterface $entityManager){}
    public function save(Appointment $appointment): void
    {
        $this->entityManager->persist($appointment);
    }

    /**
     * @throws OptimisticLockException
     * @throws ORMException
     */
    public function find(int $id): ?Appointment
    {
        return $this->entityManager->find(Appointment::class, $id);
    }
}