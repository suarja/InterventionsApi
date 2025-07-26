<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Repository\InterventionRepository;
use App\Trait\ApiResponseTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'api.')]
class InterventionsController extends AbstractController
{
    use ApiResponseTrait;

    #[Route('/interventions', name: 'api_interventions_index', methods: ['GET'])]
    public function index(InterventionRepository $interventionRepository): Response
    {
        try {
            $interventions = $interventionRepository->findAll();

            return $this->apiSuccessWithSerialization($interventions, [
                'count' => count($interventions),
            ], ['groups' => ['interventions.index']], Response::HTTP_OK);
        } catch (\Exception $e) {
            return $this->apiError(
                $e->getMessage(),
                $e->getCode(),
                ['Interventions list'],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
}
