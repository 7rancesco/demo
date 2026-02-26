<?php

namespace App\Controller;

use App\Ticketing\Application\Command\CreateTicketCommand;
use App\Ticketing\Application\Handler\CreateTicketHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class TicketController extends AbstractController
{
    #[Route('/api/tickets', name: 'app_ticket')]
    public function index(
        Request $request,
        CreateTicketHandler $handler
    ): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $command= new CreateTicketCommand(
            title: $data['title'],
            description: $data['description'],
            category: $data['category'],
            priority: (int) $data['priority'],
            createdByUserId: 1
        );
        $ticket= $handler($command);
        return $this->json([
            'id' => $ticket->getId(),
            'status' => $ticket->getStatus()->value,
        ]);
    }
}
