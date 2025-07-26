<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Repository\InterventionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class InterventionsController extends AbstractController
{
    #[Route('/api/interventions', name: 'api_interventions_index', methods: ['GET'])]
    public function index(InterventionRepository $interventionRepository): Response
    {
        $interventions = $interventionRepository->findAll();
        return $this->json($interventions, Response::HTTP_OK, [], ['groups' => ['interventions.index']]);
        }
}
