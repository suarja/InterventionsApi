<?php

namespace App\Manager;

use App\Entity\DTO\AuthRequestDto;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AuthManager
{
    public function register(
        AuthRequestDto $authRequestDto,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $manager,
    ): User {
        // Create test user
        $user = new User();
        $user->setEmail($authRequestDto->email);
        $user->setRoles(['ROLE_USER']);

        // Hash password
        $hashedPassword = $passwordHasher->hashPassword(
            $user,
            $authRequestDto->password
        );
        $user->setPassword($hashedPassword);

        // Generate API token
        $user->generateApiToken();

        $manager->persist($user);
        $manager->flush();

        if (!$passwordHasher->isPasswordValid($user, $authRequestDto->password)) {
            throw new \RuntimeException('Error while creating user');
        }

        return $user;
    }

    public function login(
        AuthRequestDto $authRequestDto,
        UserPasswordHasherInterface $passwordHasher,
        UserRepository $userRepository,
    ): ?User {
        // Find user by email
        $user = $userRepository->findOneBy(['email' => $authRequestDto->email]);
        if (!$user) {
            return null;
        }

        // Verify password
        if (!$passwordHasher->isPasswordValid($user, $authRequestDto->password)) {
            return null;
        }

        return $user;
    }
}
