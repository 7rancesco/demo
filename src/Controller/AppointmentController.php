<?php

namespace App\Controller;

use App\Appointments\Application\Command\CreateAppointmentCommand;
use App\Appointments\Application\Handler\CreateAppointmentHandler;
use App\Appointments\Domain\Model\AppointmentCategory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class AppointmentController extends AbstractController
{
    #[Route('/api/appointment', name: 'app_appointment')]
    public function index(
        Request $request,
        CreateAppointmentHandler $createAppointmentHandler
    ): JsonResponse
    {
        $data= json_decode($request->getContent(), true);
        $command= new CreateAppointmentCommand(
            1,
            new \DateTimeImmutable($data['date']),
            AppointmentCategory::from($data['category']),
            array_key_exists('officeAddress', $data) ? $data['officeAddress'] : null,
            array_key_exists('note', $data) ? $data['note'] : null,
        );
        $appointment= $createAppointmentHandler($command);
        return $this->json([
            'id' => $appointment->getId(),
            'date' => $appointment->getDate()->format('Y-m-d')
        ]);
    }
}
