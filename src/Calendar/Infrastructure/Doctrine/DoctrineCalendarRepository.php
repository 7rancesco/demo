<?php

namespace App\Calendar\Infrastructure\Doctrine;

use App\Calendar\Domain\Model\Calendar;
use App\Calendar\Domain\Repository\CalendarRepository;
use App\Calendar\Infrastructure\Symfony\Messenger\CalendarMessage;
use Doctrine\ORM\EntityManagerInterface;

class DoctrineCalendarRepository implements CalendarRepository
{
    public function __construct(
        public readonly EntityManagerInterface $entityManager
    ){}
    public function save(Calendar $calendar): void
    {
        $this->entityManager->persist($calendar);
    }

    public function find(int $id): ?Calendar
    {
        return $this->entityManager->getRepository(Calendar::class)->find($id);
    }

    public function search(
        string $title
    ): array
    {
        $qb= $this->entityManager->createQueryBuilder();
        $qb
            ->select('c')
            ->from(Calendar::class, 'c');
        $qb
            ->where('c.title LIKE :title')
            ->setParameter('title', '%' . $title . '%');

        $items= $qb
            ->getQuery()
            ->getArrayResult();

        return array_map(
            fn(array $item) => new CalendarMessage(
                title: $item['title'],
                date: $item['date']->format('Y-m-d'),
            ),
            $items
        );
    }

    public function searchTitle(string $title):array
    {
        return $this->entityManager->createQuery('
            SELECT NEW APP\Calendar\Infrastructure\Symfony\Messenger\CalendarMessage(
                c.title,
                c.date,
            )
            FROM App\Calendar\Domain\Model\Calendar c
            WHERE c.title LIKE :title
        ')
            ->setParameter('title', '%'.$title.'%')
            ->getResult();
    }
}