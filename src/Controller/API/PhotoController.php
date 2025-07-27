<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Entity\Photo;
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
class PhotoController extends AbstractController
{
    use ApiResponseTrait;

    #[Route('/photos', name: 'photos.list', methods: ['GET'])]
    public function index(Request $request, PhotoRepository $photoRepository, UploaderHelper $helper): Response
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 20);
        $offset = ($page - 1) * $limit;
        try {
            $baseUrl = $request->server->get('SYMFONY_APPLICATION_DEFAULT_ROUTE_URL');

            // Check for filters
            $serviceReference = $request->query->get('service_reference');
            $internalOrder = $request->query->get('internal_order');
            $format = $request->query->get('format');

            // Get total count and paginated results based on filters
            if ($serviceReference) {
                $total = $photoRepository->countByServiceReference($serviceReference);
                $photos = $photoRepository->findByServiceReference($serviceReference, $limit, $offset);
            } elseif ($internalOrder) {
                $total = $photoRepository->countByInternalOrder($internalOrder);
                $photos = $photoRepository->findByInternalOrder($internalOrder, $limit, $offset);
            } elseif ($format) {
                $total = $photoRepository->countByFormat($format);
                $photos = $photoRepository->findByFormat($format, $limit, $offset);
            } else {
                $total = $photoRepository->count([]);
                $photos = $photoRepository->findAllPaginated($limit, $offset);
            }

            // Apply URL override to paginated results
            foreach ($photos as $photo) {
                $photoRepository->overrideFilePath($helper, $photo, $request);
            }

            if (empty($photos) && 1 === $page) {
                return $this->apiError(
                    'NOT_FOUND',
                    'Photos not found',
                    [
                        'filters' => $request->query->all(),
                        'hint' => 'Check passed query parameters',
                    ],
                    Response::HTTP_NOT_FOUND
                );
            }

            return $this->apiSuccessWithSerialization($photos, [
                'count' => count($photos),
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit),
                'filters' => array_filter([
                    'service_reference' => $serviceReference,
                    'internal_order' => $internalOrder,
                    'format' => $format,
                ]),
            ], ['groups' => 'photos.list']);
        } catch (\Exception $e) {
            return $this->apiError(
                'INTERNAL_ERROR',
                'Failed to fetch photos',
                [],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    #[Route('/photos/{id}', name: 'photos.show', methods: ['GET'])]
    public function show(int $id, PhotoRepository $repository, UploaderHelper $helper, Request $request): JsonResponse
    {
        try {
            $baseUrl = $request->server->get('SYMFONY_APPLICATION_DEFAULT_ROUTE_URL');
            $photo = $repository->findOneWithUrl(
                $helper,
                $request,
                $id
            );

            if (!$photo) {
                return $this->apiError(
                    'NOT_FOUND',
                    'Photo not found',
                    ['id' => $id],
                    Response::HTTP_NOT_FOUND
                );
            }

            return $this->apiSuccessWithSerialization($photo, [
            ], ['groups' => ['photos.show', 'interventions.index']]);
        } catch (\Exception $e) {
            return $this->apiError(
                'INTERNAL_ERROR',
                'Internal error',
                [
                    'message' => $e->getMessage(),
                ],
                Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }
    }

    #[Route('/interventions/{id}/photos', name: 'photos.create', requirements: ['id' => Requirement::DIGITS], methods: ['POST'])]
    public function upload(
        Request $request,
        int $id,
        InterventionRepository $interventionRepository,
        PhotoRepository $photoRepository,
        ValidatorInterface $validator,
    ): Response {
        try {
            // Check if intervention exists
            $intervention = $interventionRepository->find($id);

            if (!$intervention) {
                return $this->apiError(
                    'NOT_FOUND',
                    'Intervention not found',
                    ['intervention_id' => $id],
                    Response::HTTP_NOT_FOUND
                );
            }

            // Check file upload
            $file = $request->files->get('photo');
            if (!$file) {
                return $this->apiError(
                    'BAD_REQUEST',
                    'No file uploaded',
                    ['field' => 'file', 'message' => 'File is required'],
                    Response::HTTP_BAD_REQUEST
                );
            }

            // Validate file type
            $allowedMimeTypes = ['image/jpeg', 'image/png'];
            if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
                return $this->apiError(
                    'VALIDATION_ERROR',
                    'Invalid file type',
                    [
                        'field' => 'file',
                        'message' => 'Only JPG and PNG files are allowed',
                        'received' => $file->getMimeType(),
                    ],
                    Response::HTTP_UNPROCESSABLE_ENTITY
                );
            }

            // Create photo
            $photo = new Photo();
            $photo->setIntervention($intervention);
            $photo->setImageName($file->getClientOriginalName());
            $photo->setImageFile($file);
            $photo->setFormat($file->getClientMimeType());
            $photo->setCreatedAt(new \DateTime('now'));
            $photo->setUpdatedAt(new \DateTimeImmutable('now'));
            $photo->setFilePath($file->getRealPath());

            // Validate entity
            $errors = $validator->validate($photo);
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
                    'Photo validation failed',
                    $details,
                    Response::HTTP_UNPROCESSABLE_ENTITY
                );
            }

            $photoRepository->save($photo, true);

            return $this->apiSuccessWithSerialization(
                $photo,
                [],
                ['groups' => ['upload']],
                Response::HTTP_CREATED
            );
        } catch (\Exception $e) {
            return $this->apiError(
                'INTERNAL_ERROR',
                'Internal error',
                ['message' => $e->getMessage()],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    #[Route('/photos/{id}', name: 'photos.delete', requirements: ['id' => Requirement::DIGITS], methods: ['DELETE'])]
    public function delete(int $id, PhotoRepository $photoRepository): JsonResponse
    {
        try {
            $photo = $photoRepository->find($id);

            if (!$photo) {
                return $this->apiError(
                    'NOT_FOUND',
                    'Photo not found',
                    ['id' => $id],
                    Response::HTTP_NOT_FOUND
                );
            }

            $photoRepository->remove($photo, true);

            return $this->apiSuccess(
                null,
                ['message' => 'Photo deleted successfully'],
                Response::HTTP_NO_CONTENT
            );
        } catch (\Exception $e) {
            return $this->apiError(
                'DELETE_ERROR',
                'Failed to delete photo',
                ['message' => $e->getMessage()],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
}
