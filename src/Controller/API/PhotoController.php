<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Entity\Intervention;
use App\Entity\Photo;
use App\Repository\PhotoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Vich\UploaderBundle\Templating\Helper\UploaderHelper;

class PhotoController extends AbstractController
{
    #[Route('/photos', name: 'photos.list', methods: ['GET'])]
    public function index(): Response
    {
        return $this->json([]);
    }   #[Route('api/photos', name: 'photos.list', methods: ['GET'])]
    public function createPhoto(Request $request, PhotoRepository $photoRepository, UploaderHelper $helper): Response
    {
        $baseUrl = $request->server->get('SYMFONY_APPLICATION_DEFAULT_ROUTE_URL');
        $photos = $photoRepository->findAllWithIntervention($helper, $baseUrl );

        return $this->json([
            'photos' => $photos,
            'status' => 'success',
        ], Response::HTTP_OK,
        [],
            [
               "groups" =>'photos.list'
            ]
        );
    }

    #[Route('/api/interventions/{id}/photos', name: 'photos.update', requirements: ['id' => Requirement::DIGITS], methods: ['POST'])]
    public function upload(Request $request, Intervention $intervention, EntityManagerInterface $entityManager): Response
    {
        $photo = new Photo();
        $photo->setIntervention($intervention);
        $file = $request->files->get('photo');
        $photo->setImageName($file->getClientOriginalName());
        $photo->setImageFile($file);

        $photo->setFormat($file->getClientMimeType());
        $photo->setCreatedAt(new \DateTime('now'));
        $photo->setUpdatedAt(new \DateTimeImmutable('now'));

        $photo->setFilePath($file->getRealPath());

        $entityManager->persist($photo);
        $entityManager->flush();
        # Return success response
    return $this->json(
      $photo
        , Response::HTTP_CREATED, [], [
            'groups' => ['upload']
        ]
    );
    }


}
