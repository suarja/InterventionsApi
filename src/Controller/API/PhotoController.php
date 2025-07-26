<?php

declare(strict_types=1);

namespace App\Controller\API;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PhotoController extends AbstractController
{
    #[Route('/photos', name: 'photos.list', methods: ['GET'])]
    public function index(): Response
    {
        return $this->json([]);
    }   #[Route('/photos', name: 'photos.list', methods: ['POST'])]
    public function createPhoto(): Response
    {
        return $this->json([]);
    }


}
