<?php

namespace App\Controller;

use App\Calendar\Application\Command\CreateCalendarCommand;
use App\Calendar\Application\Handler\CreateCalendarHandler;
use App\Calendar\Web\Form\CalendarDTO;
use App\Calendar\Web\Form\CalendarForm;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CalendarWebController extends AbstractController
{
    #[Route('/calendar/new', name: 'app_calendar_web')]
    public function index(Request $request, CreateCalendarHandler $createCalendarHandler): Response
    {
        $data= new CalendarDTO();
        $form= $this->createForm(CalendarForm::class, $data);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $dto= new CreateCalendarCommand(
                date: new \DateTimeImmutable($data->date->format('Y-m-d')),
                title: $data->title,
                description: $data->description,
                consultantId: $data->consultant_id,
                office: $data->office_id,
                eventType: $data->event_type
            );
            $calendar= $createCalendarHandler($dto);
            return $this->render('Calendar/form.html.twig', [
                'form' => $form->createView(),
                'preview' => 'Event id:' . $calendar . ' created successfully'
            ]);
        }
        return $this->render('Calendar/form.html.twig', [
            'form' => $form->createView(),
            'preview' => null
        ]);
    }
}
