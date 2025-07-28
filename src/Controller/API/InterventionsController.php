<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Entity\Intervention;
use App\Repository\InterventionRepository;
use App\Repository\PhotoRepository;
use App\Trait\ApiResponseTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Vich\UploaderBundle\Templating\Helper\UploaderHelper;

#[Route('/api', name: 'api.')]
class InterventionsController extends AbstractController
{
    use ApiResponseTrait;

    #[Route('/interventions', name: 'interventions.index', methods: ['GET'])]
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

    #[Route('/interventions/{id}', name: 'interventions.show', requirements: ['id' => Requirement::DIGITS], methods: ['GET'])]
    public function show(Request $request, int $id, InterventionRepository $interventionRepository, PhotoRepository $photoRepository, UploaderHelper $helper): JsonResponse
    {
        try {
            $intervention = $interventionRepository->find($id);

            if (!$intervention) {
                return $this->apiError(
                    'NOT_FOUND',
                    'Intervention not found',
                    ['id' => $id],
                    Response::HTTP_NOT_FOUND
                );
            }
            // Format photo url
            $baseUrl = $request->server->get('SYMFONY_APPLICATION_DEFAULT_ROUTE_URL');
            foreach ($intervention->getPhotos() as $photo) {
                $photoRepository->overrideFilePath($helper, $photo, $request);
            }

            return $this->apiSuccessWithSerialization(
                $intervention,
                ['photos_count' => $intervention->getPhotos()->count()],
                ['groups' => ['interventions.show']]
            );
        } catch (\Exception $e) {
            return $this->apiError(
                'INTERNAL_ERROR',
                'Failed to fetch intervention',
                ['message' => $e->getMessage()],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    #[Route('/interventions', name: 'interventions.create', methods: ['POST'])]
    public function create(
        Request $request,
        InterventionRepository $interventionRepository,
        ValidatorInterface $validator,
    ): JsonResponse {
        try {
            $data = json_decode($request->getContent(), true);

            if (!$data) {
                return $this->apiError(
                    'BAD_REQUEST',
                    'Invalid JSON data',
                    [],
                    Response::HTTP_BAD_REQUEST
                );
            }

            $intervention = new Intervention();

            if (isset($data['serviceReference'])) {
                $intervention->setServiceReference($data['serviceReference']);
            }
            if (isset($data['internalOrder'])) {
                $intervention->setInternalOrder($data['internalOrder']);
            }
            if (isset($data['description'])) {
                $intervention->setDescription($data['description']);
            }
            if (isset($data['interventionDate'])) {
                $intervention->setInterventionDate(new \DateTime($data['interventionDate']));
            }

            $intervention->setCreatedAt(new \DateTime());

            $errors = $validator->validate($intervention);
            if (count($errors) > 0) {
                $details = [];
                foreach ($errors as $error) {
                    $details[] = [
                        'field' => $error->getPropertyPath(),
                        'message' => $error->getMessage(),
                    ];
                }

                return $this->apiError(
                    'VALIDATION_ERROR',
                    'Intervention validation failed',
                    $details,
                    Response::HTTP_UNPROCESSABLE_ENTITY
                );
            }
            // Check that the intervention does not exist already
            $existingIntervention = $interventionRepository->findOneBy(['serviceReference' => $intervention->getServiceReference()]);
            if ($existingIntervention) {
                return $this->apiError(
                    'INTERNAL_ERROR',
                    'Intervention already exists',
                    ['interventionId' => $existingIntervention->getId()],
                    Response::HTTP_UNPROCESSABLE_ENTITY
                );
            }

            $interventionRepository->save($intervention, true);

            return $this->apiSuccessWithSerialization(
                $intervention,
                [],
                ['groups' => ['interventions.show']],
                Response::HTTP_CREATED
            );
        } catch (\Exception $e) {
            return $this->apiError(
                'INTERNAL_ERROR',
                'Failed to create intervention',
                ['message' => $e->getMessage()],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    #[Route('/interventions/{id}', name: 'interventions.update', requirements: ['id' => Requirement::DIGITS], methods: ['PUT'])]
    public function update(
        int $id,
        Request $request,
        InterventionRepository $interventionRepository,
        ValidatorInterface $validator,
    ): JsonResponse {
        try {
            $intervention = $interventionRepository->find($id);

            if (!$intervention) {
                return $this->apiError(
                    'NOT_FOUND',
                    'Intervention not found',
                    ['id' => $id],
                    Response::HTTP_NOT_FOUND
                );
            }

            $data = json_decode($request->getContent(), true);

            if (!$data) {
                return $this->apiError(
                    'BAD_REQUEST',
                    'Invalid JSON data',
                    [],
                    Response::HTTP_BAD_REQUEST
                );
            }

            if (isset($data['serviceReference'])) {
                $intervention->setServiceReference($data['serviceReference']);
            }
            if (isset($data['internalOrder'])) {
                $intervention->setInternalOrder($data['internalOrder']);
            }
            if (isset($data['description'])) {
                $intervention->setDescription($data['description']);
            }
            if (isset($data['interventionDate'])) {
                $intervention->setInterventionDate(new \DateTime($data['interventionDate']));
            }

            $errors = $validator->validate($intervention);
            if (count($errors) > 0) {
                $details = [];
                foreach ($errors as $error) {
                    $details[] = [
                        'field' => $error->getPropertyPath(),
                        'message' => $error->getMessage(),
                    ];
                }

                return $this->apiError(
                    'VALIDATION_ERROR',
                    'Intervention validation failed',
                    $details,
                    Response::HTTP_UNPROCESSABLE_ENTITY
                );
            }

            $interventionRepository->save($intervention, true);

            return $this->apiSuccessWithSerialization(
                $intervention,
                [],
                ['groups' => ['interventions.show']]
            );
        } catch (\Exception $e) {
            return $this->apiError(
                'INTERNAL_ERROR',
                'Failed to update intervention',
                ['message' => $e->getMessage()],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    #[Route('/interventions/{id}', name: 'interventions.delete', requirements: ['id' => Requirement::DIGITS], methods: ['DELETE'])]
    public function delete(int $id, InterventionRepository $interventionRepository): JsonResponse
    {
        try {
            $intervention = $interventionRepository->find($id);

            if (!$intervention) {
                return $this->apiError(
                    'NOT_FOUND',
                    'Intervention not found',
                    ['id' => $id],
                    Response::HTTP_NOT_FOUND
                );
            }

            $interventionRepository->remove($intervention, true);

            return $this->apiSuccess(
                null,
                ['message' => 'Intervention deleted successfully'],
                Response::HTTP_NO_CONTENT
            );
        } catch (\Exception $e) {
            return $this->apiError(
                'DELETE_ERROR',
                'Failed to delete intervention',
                ['message' => $e->getMessage()],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
}
