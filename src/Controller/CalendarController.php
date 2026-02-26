<?php

namespace App\Controller;

use App\Calendar\Application\Command\CreateCalendarCommand;
use App\Calendar\Application\Handler\CreateCalendarHandler;
use App\Calendar\Domain\Model\EventType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class CalendarController extends AbstractController
{
    #[Route('/api/calendar', name: 'app_calendar')]
    public function index(
        Request $request,
        CreateCalendarHandler $createCalendarHandler,
    ): JsonResponse
    {
        $data= json_decode($request->getContent(), true);

        $dto= new CreateCalendarCommand(
            date: new \DateTimeImmutable($data['date']),
            title: $data['title'],
            description: $data['description'],
            consultantId: $data['consultant_id'],
            office: $data['office'],
            eventType: EventType::from($data['event_type'])
        );
        $handler= $createCalendarHandler($dto);
        return $this->json(['event_id' => $handler]);
    }
}