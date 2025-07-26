<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Repository\InterventionRepository;
use App\Trait\ApiResponseTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'api.')]
class InterventionsController extends AbstractController
{
    use ApiResponseTrait;

    #[Route('/interventions', name: 'interventions_list', methods: ['GET'])]
    public function index(Request $request, InterventionRepository $interventionRepository): Response
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 20);
        $offset = ($page - 1) * $limit;
        try {
            $criteria = [];

            // Add filters if provided
            if ($reference = $request->query->get('service_reference')) {
                $criteria['serviceReference'] = $reference;
            }

            if ($order = $request->query->get('internal_order')) {
                $criteria['internalOrder'] = $order;
            }

            $interventions = $interventionRepository->findBy($criteria, ['createdAt' => 'DESC'], $limit, $offset);
            $total = $interventionRepository->count([]);

            if (!$interventions) {
                return $this->apiError(
                    'NOT_FOUND',
                    'Intervention not found',
                    ['filters' => $criteria, 'hint' => 'Check passed query parameters'],
                    Response::HTTP_NOT_FOUND,
                );
            }

            return $this->apiSuccessWithSerialization($interventions, [
                'count' => count($interventions),
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit),
            ], ['groups' => ['interventions.index']], Response::HTTP_OK);
        } catch (\Exception $e) {
            return $this->apiError(
                'API_ERROR',
                'An error occurred while retrieving the interventions list',
                ['filters' => $request->query->all(), 'hint' => 'Check passed query parameters'],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
}
