<?php

namespace App\Controller\API;

use App\Entity\DTO\AuthRequestDto;
use App\Manager\AuthManager;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/auth')]
final class AuthController extends AbstractController
{
    #[Route('/register', name: 'api_register', methods: ['POST'])]
    public function register(
        #[MapRequestPayload] AuthRequestDto $authRequestDto,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $manager,
        AuthManager $authManager,
    ): JsonResponse {
        try {
            $user = $authManager->register(
                $authRequestDto,
                $passwordHasher,
                $manager
            );

            return $this->json([
                'message' => 'User created successfully',
                'user' => [
                    'id' => $user->getId(),
                    'email' => $user->getEmail(),
                    'apiToken' => $user->getApiToken(),
                ],
            ], 201);
        } catch (\Exception $e) {
            return $this->json([
                'message' => 'Error while creating user: '.$e->getMessage(),
            ], 500);
        }
    }

    #[Route('/login', name: 'api_login', methods: ['POST'])]
    public function login(
        #[MapRequestPayload] AuthRequestDto $authRequestDto,
        UserPasswordHasherInterface $passwordHasher,
        UserRepository $userRepository,
        AuthManager $authManager,
    ): JsonResponse {
        try {
            $user = $authManager->login(
                $authRequestDto,
                $passwordHasher,
                $userRepository
            );

            if (!$user) {
                return $this->json([
                    'message' => 'Invalid credentials',
                ], 401);
            }

            return $this->json([
                'message' => 'Login successful',
                'user' => [
                    'id' => $user->getId(),
                    'email' => $user->getEmail(),
                    'apiToken' => $user->getApiToken(),
                ],
            ], 200);
        } catch (\Exception $e) {
            return $this->json([
                'message' => 'Error while logging in: '.$e->getMessage(),
            ], 500);
        }
    }
}
