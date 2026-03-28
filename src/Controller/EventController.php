<?php

namespace App\Controller;

use App\Service\EventService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EventController extends AbstractController
{
    #[Route('/event', name: 'app_event')]
    public function index(EventService $evenementService): Response
    {
        $activeEvents = $evenementService->getAllActive();

        return $this->render('event/index.html.twig', [
            'events' => $activeEvents,
        ]);
    }
}
